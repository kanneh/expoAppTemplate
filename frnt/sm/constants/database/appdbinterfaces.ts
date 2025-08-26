

export interface DBColumn{
    name: string;
    type: string;
    primaryKey?: boolean;
    unique?: boolean;
    notNull?: boolean;
    defaultValue?: any;
    autoincrement?: boolean;
}

export interface DBTable {
    name: string;
    columns: DBColumn[];
    foreignKeys?: { column: string; references: { table: string; column: string } }[];
}
export interface DBFilter{
    column: string;
    operator: '=' | '!=' | '<' | '<=' | '>' | '>=' | 'LIKE' | 'IN' | 'isnull';
    value: any;
    logicalOperator?: 'AND' | 'OR';
    subFilters?: DBFilter[];
}

export interface DBProvider{
    select: (table: string, columns?: DBColumn[], filters?: DBFilter[],limit?:[number,number]) => Promise<any>;
    insert: (table: string, data: Record<string, any>) => Promise<void>;
    update: (table: string, data: Record<string, any>, filters?: DBFilter[]) => Promise<void>;
    delete: (table: string, filters?: DBFilter[]) => Promise<void>;
    createTable: (table: DBTable) => Promise<void | boolean>;
    dropTable: (tableName: string) => Promise<void | boolean>;
    count: (table: string, filters?: DBFilter[])=> Promise<number>
    init: () => Promise<void>;
}