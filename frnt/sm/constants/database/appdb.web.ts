import { DBProvider, DBColumn, DBFilter, DBTable } from "./appdbinterfaces";
import { webDBProvider } from "./webDBProvider";


export class AppDB implements DBProvider {
    private static instance: AppDB;
    private dbProvider: webDBProvider | null = null;
    public ready: boolean = false

    private constructor() {}
    count(table: string, filters?: DBFilter[]): Promise<number>{
        if(!this.dbProvider){
            throw new Error("Database provider not initialized");
            
        }
        return this.dbProvider.count(table,filters);
    }
    init(): Promise<void>{
        return this.dbProvider ? this.dbProvider.init() : Promise.reject(new Error('Database provider not initialized'));
    }

    select(table: string, columns?: DBColumn[], filters?: DBFilter[],limit?:[number,number]): Promise<any>{
        if (!this.dbProvider) {
            throw new Error('Database provider not initialized');
        }
        return this.dbProvider.select(table, columns, filters, limit);
    }
    insert (table: string, data: Record<string, any>): Promise<void>{
        if (!this.dbProvider) {
            throw new Error('Database provider not initialized');
        }
        return this.dbProvider.insert(table, data);
    }
    update (table: string, data: Record<string, any>, filters?: DBFilter[]): Promise<void>{
        if (!this.dbProvider) {
            throw new Error('Database provider not initialized');
        }
        return this.dbProvider.update(table, data, filters);
    }
    delete (table: string, filters?: DBFilter[]): Promise<void>{
        if (!this.dbProvider) {
            throw new Error('Database provider not initialized');
        }
        return this.dbProvider.delete(table, filters);
    }
    createTable (table: DBTable): Promise<void>{
        if (!this.dbProvider) {
            throw new Error('Database provider not initialized');
        }
        return this.dbProvider.createTable(table);
    }
    dropTable (tableName: string): Promise<void>{
        if (!this.dbProvider) {
            throw new Error('Database provider not initialized');
        }
        return this.dbProvider.dropTable(tableName);
    }

    public static async getInstance(): Promise<AppDB> {
        console.log("Web AppDB.getInstance called");
        
        return new Promise<AppDB>((resolve, reject) => {
            if(AppDB.instance && AppDB.instance.ready){
                console.log("AppDb already has instance");
                
                resolve(AppDB.instance);
                return;
            }
            AppDB.instance = new AppDB();
            AppDB.instance.dbProvider = webDBProvider.instance; // Change to the desired DB provider
            AppDB.instance.dbProvider!.init().then(() => {
                // console.log("Database opened successfully.");
                console.log("Database provider initialized successfully.");
                AppDB.instance.ready = true;
                resolve(AppDB.instance);
            }).catch(error => {
                console.error("Error initializing database:", error);
                reject(error);
            }
            );
            
        }
        );
    }
}
