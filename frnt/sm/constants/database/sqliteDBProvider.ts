import { Platform } from "react-native";
import { DBColumn, DBFilter, DBProvider, DBTable } from "./appdbinterfaces";
import * as SQLite from 'expo-sqlite';

export class sqliteDBProvider implements DBProvider {
    private db: any;

    public static instance = new sqliteDBProvider();

    private constructor() {}

    init(): Promise<void> {
        return new Promise((resolve, reject) => {
            try {
                if (this.db) {
                    console.log("Database already initialized.");
                    resolve();
                    return;
                }
                console.log("Initializing SQLite database...");
                SQLite.openDatabaseAsync('app.db')
                .then(db => {
                    this.db = db;
                    console.log("Database initialized successfully.");
                    resolve();
                })
                .catch(error => {
                    console.error('Error opening database:', error);
                    reject(error);
                });
            } catch (error) {
                console.error('Error initializing AppDB:', error);
                reject(error);
                
            }
        });
    }

    private getOperatorSymbol(operator: string): string {
        switch (operator) {
            case 'isnull':
                return 'IS NULL';
            case 'IN':
                return `${operator} `;
            default:
                return `${operator} ?`;
        }
    }

    count(table: string, filters?: DBFilter[]): Promise<number> {
        return new Promise((resolve, reject) => {
            let columnNames = 'count(*) ct';
            let whereClause = '';
            let params: any[] = [];

            if (filters && filters.length > 0) {
                const filterClauses = filters.map((filter, index) => {
                    let clause = `${filter.column} ${this.getOperatorSymbol(filter.operator)}`;
                    switch(filter.operator){
                        case '!=':
                            clause = `(${filter.column} ${this.getOperatorSymbol(filter.operator)} OR ${filter.column} IS NULL)`;
                            break;
                        case 'IN':
                            let placeholders = filter.value.map(x=>'?').join(', ');
                            clause = `${filter.column} ${this.getOperatorSymbol(filter.operator)} (${placeholders})`;
                            params.push(...filter.value);
                            console.log("params:",params);
                            break;
                        default:
                            params.push(filter.value);
                            break;
                    }
                    return clause;
                });
                console.log("filter clause:",filterClauses);
                
                whereClause = ' WHERE ' + filterClauses.join(' AND ');
            }

            const sql = `SELECT ${columnNames} FROM ${table}${whereClause}`;
            console.log(sql);
            
            this.db.getAllAsync(sql, params)
            .then(result => {
                if (result && result.length > 0) {
                    resolve(result[0].ct);
                } else {
                    resolve(0);
                }
            })
            .catch(error => {
                console.error(`Error selecting from table ${table}:`, error);
                reject(error);
            });
        });
    }

    select(table: string, columns?: DBColumn[], filters?: DBFilter[],limit?:[number,number]): Promise<any> {
        return new Promise((resolve, reject) => {
            let columnNames = columns ? columns.map(col => col.name).join(', ') : '*';
            let whereClause = '';
            let limitClause = '';
            if (limit && limit.length === 2) {
                limitClause = ` LIMIT ${limit[0]} OFFSET ${limit[1]}`;
            }
            let params: any[] = [];
            let hasIn: boolean = false;

            if (filters && filters.length > 0) {
                const filterClauses = filters.map((filter, index) => {
                    let clause = `${filter.column} ${this.getOperatorSymbol(filter.operator)}`;
                    switch(filter.operator){
                        case '!=':
                            clause = `(${filter.column} ${this.getOperatorSymbol(filter.operator)} OR ${filter.column} IS NULL)`;
                            break;
                        case 'IN':
                            hasIn = true;
                            let placeholders = filter.value.map(x=>'?').join(', ');
                            clause = `${filter.column} ${this.getOperatorSymbol(filter.operator)}(${placeholders})`;
                            params.push(...filter.value);
                            console.log("params:",params);
                            break;
                    }
                    if (filter.operator !== 'isnull' && filter.operator !== "IN") {
                        params.push(filter.value);
                    }
                    return clause;
                });
                whereClause = ' WHERE ' + filterClauses.join(' AND ');
            }

            const sql = `SELECT ${columnNames} FROM ${table}${whereClause}${limitClause}`;
            console.log(sql);

            this.db.getAllAsync(sql, params)
            .then(result => {
                if (result && result.length > 0) {
                    resolve(result);
                } else {
                    resolve([]);
                }
            })
            .catch(error => {
                console.error(`Error selecting from table ${table}:`, error);
                reject(error);
            });
            
            // if(hasIn && Platform.OS == 'ios'){
            //     this.db.execAsync(sql,params)
            //     .then(res=>{
            //         const result = res[0]?.rows?._array ?? [];
            //         resolve(result);
            //     })
            //     .catch(err=>{
            //         console.error(`Error selecting from table ${table}:`, error);
            //         reject(error);
            //     })

            // }else{
            //     this.db.getAllAsync(sql, params)
            //     .then(result => {
            //         if (result && result.length > 0) {
            //             resolve(result);
            //         } else {
            //             resolve([]);
            //         }
            //     })
            //     .catch(error => {
            //         console.error(`Error selecting from table ${table}:`, error);
            //         reject(error);
            //     });
            // }
        });
    }
    insert(table: string, data: Record<string, any>): Promise<void> {
        return new Promise((resolve, reject) => {
            const columns = Object.keys(data).join(', ');
            const placeholders = Object.keys(data).map(() => '?').join(', ');
            const params = Object.values(data);

            const sql = `INSERT INTO ${table} (${columns}) VALUES (${placeholders})`;
            this.db.runAsync(sql, params)
            .then(() => resolve())
            .catch(error => {
                console.error(`Error inserting into table ${table}:`, error);
                reject(error);
            }
            );
        });

    }
    update(table: string, data: Record<string, any>, filters?: DBFilter[]): Promise<void> {
        return new Promise((resolve, reject) => {
            const setClause = Object.keys(data).map(col => `${col} = ?`).join(', ');
            const params = Object.values(data);
            let whereClause = '';
            if (filters && filters.length > 0) {
                const filterClauses = filters.map((filter, index) => {
                    let clause = `${filter.column} ${filter.operator} ?`;
                    params.push(filter.value);
                    return clause;
                });
                whereClause = ' WHERE ' + filterClauses.join(' AND ');
            }

            const sql = `UPDATE ${table} SET ${setClause}${whereClause}`;
            this.db.runAsync(sql, params)
            .then(() => resolve())
            .catch(error => {
                console.error(`Error updating table ${table}:`, error);
                reject(error);
            }
            );
        });
        
    };
    delete(table: string, filters?: DBFilter[]): Promise<void>{
        return new Promise((resolve, reject) => {
            let whereClause = '';
            let params: any[] = [];

            if (filters && filters.length > 0) {
                const filterClauses = filters.map((filter, index) => {
                    let clause = `${filter.column} ${filter.operator} ?`;
                    params.push(filter.value);
                    return clause;
                });
                whereClause = ' WHERE ' + filterClauses.join(' AND ');
            }

            const sql = `DELETE FROM ${table}${whereClause}`;
            this.db.runAsync(sql, params)
            .then(() => resolve())
            .catch(error => {
                console.error(`Error deleting from table ${table}:`, error);
                reject(error);
            }
            );
        });
    }
    createTable(table: DBTable): Promise<void>{
        return new Promise((resolve, reject) => {
            const columnDefinitions = table.columns.map(col => {
                let definition = `${col.name} ${col.type}`;
                if (col.primaryKey) definition += ' PRIMARY KEY';
                if (col.unique) definition += ' UNIQUE';
                if (col.notNull) definition += ' NOT NULL';
                if (col.defaultValue !== undefined) definition += ` DEFAULT ${col.defaultValue}`;
                if (col.autoincrement) definition += ' AUTOINCREMENT';
                return definition;
            }).join(', ');

            const sql = `CREATE TABLE IF NOT EXISTS ${table.name} (${columnDefinitions})`;
            this.db.execAsync(sql)
            .then(() => resolve())
            .catch(error => {
                console.error(`Error creating table ${table.name}:`, error);
                reject(error);
            });
        });
    }
    dropTable(tableName: string): Promise<void>{
        console.log("Droping",tableName);
        
        return new Promise((resolve, reject) => {
            const sql = `DROP TABLE IF EXISTS ${tableName}`;
            this.db.execAsync(sql)
            .then(()=>{
                console.log(`Droped Table ${tableName}`);
                resolve()
            })
            .catch(error => {
                console.error(`Error dropping table ${tableName}:`, error);
                reject(error);
            });
        });
    }
}