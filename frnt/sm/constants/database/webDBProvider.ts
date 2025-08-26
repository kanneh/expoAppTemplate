import { DBColumn, DBFilter, DBProvider, DBTable } from "./appdbinterfaces";

export class webDBProvider implements DBProvider {
    private db: IDBDatabase | null = null;
    public static instance = new webDBProvider();
    public ready: boolean = false;

    private pendingCreates: DBTable[] = [];
    private pendingDrops: string[] = [];

    private constructor() {}

    /**
     * Initialize database if not already open.
     */
    public async init(): Promise<void> {
        return new Promise((resolve, reject) => {
            if (this.db && this.ready) {
                console.log("webdb initialized already");
                
                resolve();
                return;
            }

            this.openDB().then(db => {
                this.db = db;
                this.ready = true;
                console.log("webdb initialized");
                resolve();
            }).catch(error => {
                console.error("Error opening database:", error);
                reject(error);
            });
        });
    }

    private openDB(version?: number): Promise<IDBDatabase> {
        console.log("Opening web db");
        
        return new Promise((resolve, reject) => {
            const request = indexedDB.open("appdb", version);

            request.onsuccess = () => resolve(request.result);
            request.onerror = () => reject(request.error);
        });
    }

    private async getCurrentVersion(): Promise<number> {
        // const db = await this.openDB();
        const version = this.db?.version ?? 0;
        // db.close();
        return version;
    }
    waitQuee(): Promise<void> {
        if (this.ready) return Promise.resolve();
        return new Promise(resolve => {
            const check = () => {
                if (this.ready) {
                    resolve();
                } else {
                    setTimeout(check, 200);
                }
            };
            check();
        });
    }
    

    public async createTable(table: DBTable): Promise<void | boolean> {
        if (!this.ready) {
            console.log("Create operation already in progress, queuing:", table.name);
            this.pendingCreates.push(table);
            return this.waitQuee();
        }
        this.ready = false;
        const currentVersion = await this.getCurrentVersion();
        console.log("current version:",currentVersion);

        if (this.db && this.db.objectStoreNames.contains(table.name)) {
            console.log("Table already exists, no need to create:", table.name);
            this.ready = true;
            if (this.pendingCreates.length > 0) {
                console.log("Processing pending create operations");
                return this.createTable(this.pendingCreates.shift()!)
            }
            if(this.pendingDrops.length > 0){
                return this.dropTable(this.pendingDrops.shift()!);
            }
            return Promise.resolve();
        }
        
        this.db?.close();

        return new Promise((resolve, reject) => {
            const request = indexedDB.open("appdb", currentVersion + 1);

            console.log("web db opened with new version");
            

            request.onupgradeneeded = () => {
                console.log("upgrading web db");
                
                const db = request.result;

                if (!db.objectStoreNames.contains(table.name)) {

                    const pk = table.columns.find(c => c.primaryKey)?.name || "id";
                    const store = db.createObjectStore(table.name, { keyPath: pk, autoIncrement: true });

                    table.columns.forEach(col => {
                        if (!col.primaryKey) {
                            store.createIndex(col.name, col.name, { unique: col.unique || false });
                        }
                    });
                }else{
                    console.log("stores already has it",db.objectStoreNames);
                    
                }
            };

            request.onsuccess = () => {
                console.log(`Created ${table.name}`);
                
                if (this.db) this.db.close();
                this.db = request.result;
                this.ready = true;
                if (this.pendingCreates.length > 0) {
                    console.log("Processing pending create operations");
                    return this.createTable(this.pendingCreates.shift()!)
                }
                if(this.pendingDrops.length > 0){
                    console.log("Processing Pending drop Operation");
                    return this.dropTable(this.pendingDrops.shift()!);
                }
                resolve();
            };

            request.onerror = () => reject(request.error);
        });
    }

    public async dropTable(tableName: string): Promise<void> {
        if(!this.ready){
            this.pendingDrops.push(tableName);
            console.log("Waiting quee");
            return this.waitQuee();
        }
        console.log("Droping",tableName);
        
        this.ready = false;
        const currentVersion = await this.getCurrentVersion();

        return new Promise((resolve, reject) => {
            if(!this.db?.objectStoreNames.contains(tableName)){
                console.log("Table:",tableName,"does not exists");
                if(this.pendingDrops.length > 0){
                    console.log("There are",this.pendingDrops.length,"drops pending");
                    this.ready=true;
                    return this.dropTable(this.pendingDrops.shift()!);
                }
                if(this.pendingCreates.length > 0){
                    this.ready=true;
                    return this.createTable(this.pendingCreates.shift()!);
                }
                this.ready = true;
                resolve();
                return;
            }

            // this.db.deleteObjectStore(tableName);
            // console.log("Droped table:", tableName);
            this.db.close();

            const request = indexedDB.open("appdb", currentVersion + 1);

            request.onupgradeneeded = () => {
                const db = request.result;
                this.db = db; // Update the db reference
                if (db.objectStoreNames.contains(tableName)) {
                    db.deleteObjectStore(tableName);
                }
            };

            request.onsuccess = () => {
                console.log(`Droped ${tableName}`);
                
                if (this.db) this.db.close();
                this.db = request.result;
                this.ready = true;
                if(this.pendingDrops.length > 0){
                    console.log("Continuing pending drops");
                    
                    return this.dropTable(this.pendingDrops.shift()!);
                }
                if(this.pendingCreates.length > 0){
                    console.log("Continuing Pending Creates");
                    
                    return this.createTable(this.pendingCreates.shift()!);
                }
                resolve();
            };

            request.onerror = () => reject(request.error);
        });
    }

    private getStore(table: string, mode: IDBTransactionMode): IDBObjectStore {
        if (!this.db) throw new Error("Database not initialized");
        return this.db.transaction(table, mode).objectStore(table);
    }

    /**
     * SELECT with optional filters, using indexes when possible.
     */
    public async select(table: string, columns?: DBColumn[], filters?: DBFilter[],limit?:[number,number]): Promise<any> {
        const store = this.getStore(table, "readonly");

        return new Promise((resolve, reject) => {
            if (filters && filters.length === 1 && !filters[0].subFilters) {
                // Use index if exists for single-column filter
                const filter = filters[0];
                if (store.indexNames.contains(filter.column)) {
                    const index = store.index(filter.column);

                    let range: IDBKeyRange | undefined;
                    switch (filter.operator) {
                        case "=":
                            range = IDBKeyRange.only(filter.value);
                            break;
                        case ">":
                            range = IDBKeyRange.lowerBound(filter.value, true);
                            break;
                        case ">=":
                            range = IDBKeyRange.lowerBound(filter.value);
                            break;
                        case "<":
                            range = IDBKeyRange.upperBound(filter.value, true);
                            break;
                        case "<=":
                            range = IDBKeyRange.upperBound(filter.value);
                            break;
                        case "IN":
                            // IN not directly supported in IndexedDB; fall back to getAll + filter
                            break;
                        case "LIKE":
                            // LIKE not directly supported in IndexedDB; fall back
                            break;
                    }

                    if (range) {
                        const req = index.getAll(range);
                        req.onsuccess = () => {
                            let result = req.result;
                            if(limit && limit.length === 2) {
                                result = result.slice(limit[1], limit[0]+limit[1]);
                            }
                            resolve(result);
                        }
                        req.onerror = () => reject(req.error);
                        return;
                    }
                }
            }

            // Fallback: get all + JS filter
            const request = store.getAll();
            request.onsuccess = () => {
                let results = request.result;
                if (filters && filters.length > 0) {
                    results = results.filter(item => this.applyFilters(item, filters));
                }
                if(limit && limit.length === 2) {
                    results = results.slice(limit[1], limit[0]+limit[1]);
                }
                resolve(results);
            };
            request.onerror = () => reject(request.error);
        });
    }

    public async insert(table: string, data: Record<string, any>): Promise<void> {
        const store = this.getStore(table, "readwrite");

        return new Promise((resolve, reject) => {
            const request = store.add(data);
            request.onsuccess = () => resolve();
            request.onerror = () => reject(request.error);
        });
    }

    public async update(table: string, data: Record<string, any>, filters?: DBFilter[]): Promise<void> {
        const store = this.getStore(table, "readwrite");

        return new Promise((resolve, reject) => {
            const request = store.getAll();
            request.onsuccess = () => {
                let results = request.result;
                if (filters && filters.length) {
                    results = results.filter(item => this.applyFilters(item, filters));
                }
                results.forEach(item => {
                    // Object.assign(item, data);
                    const updated = {...item,...data};
                    store.put(updated);
                });
                resolve();
            };
            request.onerror = () => reject(request.error);
        });
    }

    public async delete(table: string, filters?: DBFilter[]): Promise<void> {
        const store = this.getStore(table, "readwrite");

        return new Promise((resolve, reject) => {
            const request = store.getAll();
            request.onsuccess = () => {
                let results = request.result;
                if (filters && filters.length) {
                    results = results.filter(item => this.applyFilters(item, filters));
                }
                results.forEach(item => {
                    if ("id" in item) store.delete(item.id);
                });
                resolve();
            };
            request.onerror = () => reject(request.error);
        });
    }

    /**
     * Apply filter array to a single item.
     */
    private applyFilters(item: any, filters: DBFilter[]): boolean {
        return filters.every(filter => {
            const value = item[filter.column];
            switch (filter.operator) {
                case "=": return value === filter.value;
                case "!=": return value !== filter.value;
                case "<": return value < filter.value;
                case "<=": return value <= filter.value;
                case ">": return value > filter.value;
                case ">=": return value >= filter.value;
                case "LIKE": return String(value ?? "").toLowerCase().includes(String(filter.value).toLowerCase());
                case "IN": return Array.isArray(filter.value) && filter.value.includes(value);
                case "isnull": return value === null || value === undefined;
                default: return true;
            }
        });
    }

    /**
     * Counts the number of items in a specified object store, optionally applying filters.
     */
    public async count(table: string, filters?: DBFilter[]): Promise<number> {
        const store = this.getStore(table, "readonly");

        return new Promise((resolve, reject) => {
            if (!filters || filters.length === 0) {
                // If no filters, use the native count() method for efficiency
                const request = store.count();
                request.onsuccess = () => resolve(request.result);
                request.onerror = () => reject(request.error);
            } else {
                // If filters are present, fall back to getting all and filtering in JS
                const request = store.getAll();
                request.onsuccess = () => {
                    const results = request.result;
                    const filteredResults = results.filter(item => this.applyFilters(item, filters));
                    resolve(filteredResults.length);
                };
                request.onerror = () => reject(request.error);
            }
        });
    }
}
