import { DBColumn, DBFilter, DBProvider, DBTable } from "./appdb.native";

export class webDBProvider implements DBProvider{
    private db: IDBDatabase | null = null;

    public static instance = new webDBProvider();

    private constructor() {
        this.initializeDatabase();
    }
    select (table: string, columns?: DBColumn[], filters?: DBFilter[]): Promise<any>{
        return new Promise((resolve, reject) => {
            if (!this.db) {
                reject(new Error('Database not initialized'));
                return;
            }
            const transaction = this.db.transaction(table, 'readonly');
            const store = transaction.objectStore(table);
            const request = store.getAll();

            request.onsuccess = () => {
                let results = request.result;
                if (filters && filters.length > 0) {
                    results = results.filter(item => {
                        return filters.every(filter => {
                            switch (filter.operator) {
                                case '=':
                                    return item[filter.column] === filter.value;
                                case '!=':
                                    return item[filter.column] !== filter.value;
                                case '<':
                                    return item[filter.column] < filter.value;
                                case '<=':
                                    return item[filter.column] <= filter.value;
                                case '>':
                                    return item[filter.column] > filter.value;
                                case '>=':
                                    return item[filter.column] >= filter.value;
                                case 'LIKE':
                                    return item[filter.column].includes(filter.value);
                                case 'IN':
                                    return filter.value.includes(item[filter.column]);
                                default:
                                    return true;
                            }
                        });
                    });
                }
                resolve(results);
            };

            request.onerror = () => {
                reject(request.error);
            };
        });
    }
    insert (table: string, data: Record<string, any>): Promise<void>{
        return new Promise((resolve, reject) => {
            if (!this.db) {
                reject(new Error('Database not initialized'));
                return;
            }
            const transaction = this.db.transaction(table, 'readwrite');
            const store = transaction.objectStore(table);
            const request = store.add(data);

            request.onsuccess = () => {
                resolve();
            };

            request.onerror = () => {
                reject(request.error);
            };
        });
    }
    update (table: string, data: Record<string, any>, filters?: DBFilter[]): Promise<void>{
        return new Promise((resolve, reject) => {
            if (!this.db) {
                reject(new Error('Database not initialized'));
                return;
            }
            const transaction = this.db.transaction(table, 'readwrite');
            const store = transaction.objectStore(table);
            const request = store.getAll();

            request.onsuccess = () => {
                let results = request.result;
                if (filters && filters.length > 0) {
                    results = results.filter(item => {
                        return filters.every(filter => {
                            switch (filter.operator) {
                                case '=':
                                    return item[filter.column] === filter.value;
                                case '!=':
                                    return item[filter.column] !== filter.value;
                                case '<':
                                    return item[filter.column] < filter.value;
                                case '<=':
                                    return item[filter.column] <= filter.value;
                                case '>':
                                    return item[filter.column] > filter.value;
                                case '>=':
                                    return item[filter.column] >= filter.value;
                                case 'LIKE':
                                    return item[filter.column].includes(filter.value);
                                case 'IN':
                                    return filter.value.includes(item[filter.column]);
                                default:
                                    return true;
                            }
                        });
                    });
                }
                results.forEach(item => {
                    Object.assign(item, data);
                    store.put(item);
                });
                resolve();
            };

            request.onerror = () => {
                reject(request.error);
            };
        });
    }
    delete (table: string, filters?: DBFilter[]): Promise<void>{
        return new Promise((resolve, reject) => {
            if (!this.db) {
                reject(new Error('Database not initialized'));
                return;
            }
            const transaction = this.db.transaction(table, 'readwrite');
            const store = transaction.objectStore(table);
            const request = store.getAll();

            request.onsuccess = () => {
                let results = request.result;
                if (filters && filters.length > 0) {
                    results = results.filter(item => {
                        return filters.every(filter => {
                            switch (filter.operator) {
                                case '=':
                                    return item[filter.column] === filter.value;
                                case '!=':
                                    return item[filter.column] !== filter.value;
                                case '<':
                                    return item[filter.column] < filter.value;
                                case '<=':
                                    return item[filter.column] <= filter.value;
                                case '>':
                                    return item[filter.column] > filter.value;
                                case '>=':
                                    return item[filter.column] >= filter.value;
                                case 'LIKE':
                                    return item[filter.column].includes(filter.value);
                                case 'IN':
                                    return filter.value.includes(item[filter.column]);
                                default:
                                    return true;
                            }
                        });
                    });
                }
                results.forEach(item => {
                    store.delete(item.id); // Assuming each item has an 'id' property
                });
                resolve();
            };

            request.onerror = () => {
                reject(request.error);
            };
        });
    }
    createTable (table: DBTable, columns: DBColumn[]): Promise<void>{
        return new Promise((resolve, reject) => {
            if (!this.db) {
                reject(new Error('Database not initialized'));
                return;
            }
            const transaction = this.db.transaction('system', 'readwrite');
            const store = transaction.objectStore('system');
            const request = store.createIndex(table.name, columns.map(col => col.name).join(','));

            request.onsuccess = () => {
                resolve();
            };

            request.onerror = () => {
                reject(request.error);
            };
        });
    }
    dropTable (tableName: string): Promise<void>{
        return new Promise((resolve, reject) => {
            if (!this.db) {
                reject(new Error('Database not initialized'));
                return;
            }
            const transaction = this.db.transaction('system', 'readwrite');
            const store = transaction.objectStore('system');
            const request = store.deleteIndex(tableName);

            request.onsuccess = () => {
                resolve();
            };

            request.onerror = () => {
                reject(request.error);
            };
        });
    }

    private initializeDatabase(): void {
        const request = indexedDB.open('appdb', 1);
        request.onupgradeneeded = (event) => {
            this.db = (event.target as IDBOpenDBRequest).result;
            // Initialize your database schema here
        };
        request.onsuccess = (event) => {
            this.db = (event.target as IDBOpenDBRequest).result;
        };
        request.onerror = (event) => {
            console.error('Error opening IndexedDB:', (event.target as IDBOpenDBRequest).error);
        };
    }
}