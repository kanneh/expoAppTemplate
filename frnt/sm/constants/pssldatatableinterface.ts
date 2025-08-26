export interface ColumnConfig {
    label?: string;
    data?: string;
    sortable?: boolean;
    flex?: number;
    create?: boolean; // Optional, if true, the column is for creating new entries
    edit?: boolean; // Optional, if true, the column is for editing existing entries
    delete?: boolean; // Optional, if true, the column is for deleting entries
    render?: (type:String, item: any, row: any) => React.ReactNode; // Optional, custom render function for the column
    visible?:boolean;
}
export interface ButtonConfig {
    label: string;
    action: () => void;
    style?: React.CSSProperties;
    disabled?: boolean;
    icon?: string; // Assuming icon is a string, could be a URL or an icon name
    iconStyle?: React.CSSProperties;
    textStyle?: React.CSSProperties;
    tooltip?: string; // Optional tooltip text
    tooltipStyle?: React.CSSProperties; // Optional style for the tooltip
    tooltipPosition?: 'top' | 'bottom' | 'left' | 'right'; // Optional position for the tooltip
    tooltipVisible?: boolean; // Optional flag to control tooltip visibility
}
export interface AjaxConfig{
    url: string;
    method?: 'GET' | 'POST' | 'PUT' | 'DELETE';
    headers?: Record<string, string>;
    body?: any;
    params?: Record<string, string>;
}
export interface PSSLDatatableProps {
    conf: {
        data?: any[];
        columns?: ColumnConfig[];
        sortBy?: [string, 'asc' | 'desc'];
        ajax?: AjaxConfig;
        buttons?: ButtonConfig[];
        allowAdd?: boolean;
        allowEdit?: boolean;
        allowDelete?: boolean;
        select?: boolean; // Optional, if true, the table allows row selection
        onAdd?: (item: any) => void; // Optional, callback for adding new items
        onEdit?: (item: any) => void; // Optional, callback for editing items
        onDelete?: (item: any) => void; // Optional, callback for deleting items
        datasource?: PSSLDatatableSource; // Optional, a data source object for fetching data
    };
}

export interface PSSLDatatableFilter{
    data: string; // The data field to filter on
    value: string | number; // The value to filter by
    operator: '=' | '!=' | '<' | '<=' | '>' | '>=' | 'LIKE' | 'IN' | 'isnull';
    value2?: string | number; // Optional, used for 'between' operator
}
export interface PSSLDatatableRowLimit{
    limit: number; // The maximum number of rows to return
    offset?: number; // Optional, used for pagination, default is 0
}

export interface PSSLDatatableSource{
    getData: (filters?:PSSLDatatableFilter[],limit?:PSSLDatatableRowLimit) => Promise<any[]>;
    addData: (item: any) => Promise<any>;
    editData: (item: any) => Promise<any>;
    deleteData: (item: any) => Promise<any>;
    reload: boolean;
    onReload?: any;
    getTotalRecords:()=>Promise<number>;
}