import AppFetch from '@/constants/appfetch';
import { Ionicons, MaterialIcons } from '@expo/vector-icons';
import * as React from 'react';
import { View, Text, TouchableOpacity, Button, ActivityIndicator, TextInput, Modal, Alert, Platform } from "react-native";
import DropDownPicker from 'react-native-dropdown-picker';
import { IconSymbol } from './ui/IconSymbol';
import { PSSLDatatableProps, ColumnConfig } from '@/constants/pssldatatableinterface';



export function PSSLDatatable({conf}: PSSLDatatableProps) {

    const [page, setPage] = React.useState(0);
    const [totalRecords,setTotalRecords] = React.useState(0);
    const [numberOfItemsPerPageList] = React.useState([5, 10, 15]);
    const [itemsPerPage, setItemsPerPage] = React.useState(numberOfItemsPerPageList[0]);
    const [sortBy, setSortBy] = React.useState(['','asc']);
    const [tbconf, setConf] = React.useState<{ columns: ColumnConfig[] }>({ columns: [] });
    const [data, setData] = React.useState<any[]>([]);
    const [isLoading, setIsLoading] = React.useState(true);
    const [refresh, setRefresh] = React.useState(true);

    //Editting
    const [allowAdd, setAllowAdd] = React.useState(conf.allowAdd || false);
    const [allowEdit, setAllowEdit] = React.useState(conf.allowEdit || false);
    const [allowDelete, setAllowDelete] = React.useState(conf.allowDelete || false);
    const [selectedRows, setSelectedRows] = React.useState<any[]>([]);
    const [editedItem, setEditedItem] = React.useState<any>(null);
    const [itemToEdite, setItemToEdite] = React.useState<any>(null);
    const [showEditModal, setShowEditModal] = React.useState(false);
    const [newItem, setNewItem] = React.useState<any>({});

    const isAjax = conf && conf.ajax && conf.ajax.url ? true : false;
    const isDao = conf && conf.datasource ? true : false;
    const initialData = conf?.data || [];
    const ajaxURL = conf?.ajax?.url || '';


    let from = page * itemsPerPage;
    let to = Math.min((page + 1) * itemsPerPage, data.length);

    // console.log(allowAdd, allowEdit, allowDelete);
    


    if(isDao){
        from = 0;
        to = itemsPerPage
    }
    if(itemsPerPage < 0){
        from = 0;
        to = data.length;
    }

    if(isDao){
        conf.datasource!.onReload = ()=>{
            console.log("Reload requested by data source");
            
            setRefresh(prev=>!prev);
        }
    }

    // console.log(conf);

    React.useEffect(() => {
        let dconf: { columns: ColumnConfig[] } = {
            columns: []
        };
        if( conf && conf.sortBy ) {
            setSortBy(conf.sortBy);
        }
        // console.log('Configuring columns:', conf);
        
        if(conf && conf.columns) {
            dconf.columns = conf.columns.map((col) => {
                return {
                    label: col.label || col.data,
                    data: col.data,
                    sortable: col.sortable !== false,
                    flex: col.flex || 1,
                    render: col.render || ((type, item, row) => {
                        return <Text style={{ flex: 1, textAlign: 'left' }}>{item || '-'}</Text>;
                    }),
                    create: col.create || false,
                    edit: col.edit || false,
                    delete: col.delete || false,
                };
            });
        }else if(conf && conf.data) {
            dconf.columns = Object.keys(conf.data[0] || {}).map((key) => {
                return {
                    label: key.charAt(0).toUpperCase() + key.slice(1),
                    data: key,
                    sortable: true,
                    flex: 1,
                    render: ((type, item, row) => {
                        return <Text style={{ flex: 1, textAlign: 'left' }}>{item || '-'}</Text>;
                    }),
                    create: false,
                    edit: false,
                    delete: false,
                };
            });
        }else if(data && data.length > 0) {
            dconf.columns = Object.keys(data[0] || {}).map((key) => {  
                return {
                    label: key.charAt(0).toUpperCase() + key.slice(1),
                    data: key,
                    sortable: true,
                    flex: 1,
                    render: ((type, item, row) => {
                        return <Text style={{ flex: 1, textAlign: 'left' }}>{item || '-'}</Text>;
                    }),
                    create: false,
                    edit: false,
                    delete: false,
                };
            });
        }
        // console.log(conf);
        // console.log(dconf);
        setConf(dconf);
    }, [conf]);

    React.useEffect(() => {
        setPage(0);
    }, [itemsPerPage]);

    React.useEffect(() => {
        if (!sortBy[0]) return;
        const [key, order] = sortBy;
        if (key && order) {
            if (order === 'asc') {
                setData(prevData => [...prevData].sort((a, b) => a[key] > b[key] ? 1 : -1));
            }else if (order === 'desc') {
                setData(prevData => [...prevData].sort((a, b) => a[key] < b[key] ? 1 : -1));
            }
        }
    }, [sortBy]);

    React.useEffect(() => {
        if (isAjax) {
            setIsLoading(true);
            AppFetch.instance.post(conf.ajax?.url, conf.ajax?.body || {}, conf.ajax?.headers || {}).then((resp) => {
                if (resp) {
                    setData(resp);
                } else {
                    setData([]);
                }
                setIsLoading(false);
            }).catch((error) => {
                console.error('Error fetching data:', error);
                setData([]);
                setIsLoading(false);
            });
            setSelectedRows([]);
        }
    }, [refresh,page]);

    React.useEffect(() => {
        if (isDao) {
            setIsLoading(true);
            console.log('Fetching data from DAO:', conf.datasource);
            
            conf.datasource?.getData([],{limit:itemsPerPage,offset:page*itemsPerPage}).then((resp) => {
                if (resp) {
                    console.log("Received from DAO:",resp);
                    
                    setData(resp);
                } else {
                    setData([]);
                }
                setIsLoading(false);
            }).catch((error) => {
                console.error('Error fetching data from DAO:', error);
                setData([]);
                setIsLoading(false);
            });
            setSelectedRows([]);
        }
    }, [refresh,page]);

    React.useEffect(()=>{
        if(isDao){
            conf.datasource?.getTotalRecords().then(totalitems=>{
                setTotalRecords(totalitems);
            });
        }else{
            setTotalRecords(data.length);
        }
    },[refresh])

    React.useEffect(() => {
        if (!isAjax && !isDao) {
            setData(initialData);
            setIsLoading(false);
        }
    }, []);

    const handleRowLongPress = (item: any) => {
        if (allowEdit) {
            setEditedItem(item);
            setItemToEdite(item);
            setShowEditModal(true);
        }
    }
    const handleRowSelect = (item: any) => {
        if (selectedRows.includes(item)) {
            setSelectedRows(selectedRows.filter((row) => row !== item));
        } else {
            setSelectedRows([...selectedRows, item]);
        }
    };

    const deleteRows = ()=>{
        const updatedData = data.filter((item) => !selectedRows.includes(item));
        setData(updatedData);
        if(conf.onDelete){
            conf.onDelete(selectedRows);
        }
        if(isDao){
            selectedRows.forEach(row=>{
                conf.datasource?.deleteData(row)
            })
        }
        setSelectedRows([]);
    }

    return(
        <View style={{ flex: 1, padding: 16, width: '100%', height: '100%' }}>
            <View style={{ flexDirection: 'row', justifyContent: 'flex-end', marginBottom: 10 }}>
                { (conf.buttons && conf.buttons.length > 0) && (
                        conf.buttons.map((button, index) => (
                            <TouchableOpacity
                                key={index}
                                onPress={button.action}
                                style={{
                                    backgroundColor: '#007BFF',
                                    padding: 10,
                                    borderRadius: 5,
                                    marginLeft: 5,
                                    flexDirection: 'row',
                                    alignItems: 'center'
                                }}
                                disabled={button.disabled}
                            >
                                {button.icon && <Text style={{ marginRight: 5 }}>{button.icon}</Text>}
                                <Text style={{ color: '#fff', ...button.textStyle }}>{button.label}</Text>
                            </TouchableOpacity>
                        ))
                )}
                <TouchableOpacity
                    onPress={() => {
                        setRefresh(!refresh);
                    }}
                    style={{
                        // backgroundColor: '#28a745',
                        padding: 10,
                        borderRadius: 5,
                        marginLeft: 5,
                        flexDirection: 'row',
                        alignItems: 'center'
                    }}
                >
                    <Ionicons name="refresh" size={24} color={'#2845a7'}/>
                    {/* <Text style={{ color: '#fff', marginLeft: 5 }}>Add</Text> */}
                </TouchableOpacity>
                {allowAdd && (
                    <TouchableOpacity
                        onPress={() => {
                            if(!conf.columns.find((col) => col.create))
                                return;

                            setEditedItem(null);
                            let mItm = {};
                            tbconf.columns.forEach((col) => {
                                if (col.create) {
                                    mItm[col.data] = '';
                                }
                            });
                            console.log('Creating new item:', mItm);
                            setNewItem(mItm);
                            setShowEditModal(true);
                        }}
                        style={{
                            // backgroundColor: '#28a745',
                            padding: 10,
                            borderRadius: 5,
                            marginLeft: 5,
                            flexDirection: 'row',
                            alignItems: 'center'
                        }}
                    >
                        <Ionicons name="add" size={24} color={'#28a745'}/>
                        {/* <Text style={{ color: '#fff', marginLeft: 5 }}>Add</Text> */}
                    </TouchableOpacity>
                )}
                {allowEdit && (
                    <TouchableOpacity
                        onPress={() => {
                            if(!conf.columns.find((col) => col.edit))
                                return;

                            setEditedItem(selectedRows.length === 1 ? selectedRows[0] : null);
                            setItemToEdite(selectedRows.length === 1 ? selectedRows[0] : null);
                            
                            console.log('Starting Edit of item:', editedItem);
                            setNewItem(null);
                            setShowEditModal(true);
                        }}
                        style={{
                            // backgroundColor: '#a8a745',
                            padding: 10,
                            borderRadius: 5,
                            marginLeft: 5,
                            flexDirection: 'row',
                            alignItems: 'center'
                        }}
                        disabled={selectedRows.length == 0}
                    >
                        <Ionicons name="pencil-outline" size={24} color={'#e6a043'}/>
                        {/* <Text style={{ color: '#fff', marginLeft: 5 }}>Edit</Text> */}
                    </TouchableOpacity>
                )}
                {allowDelete && (
                    <TouchableOpacity
                        onPress={() => {
                            if(selectedRows.length == 0)
                                return;
                            
                            if(Platform.OS == 'web' && confirm('Are you sure you want to delete the selected rows?')) {
                                deleteRows()
                            }else{
                                Alert.alert(
                                    'Delete Rows',
                                    'Are you sure you want to delete the selected rows?',
                                    [
                                        {
                                            text: 'Cancel',
                                            onPress: () => console.log('Cancel Pressed'),
                                            style: 'cancel'
                                        },
                                        {
                                            text:'Ok',
                                            onPress: () => deleteRows()
                                        }
                                    ],
                                    {cancelable: false}
                                );
                            }
                        }}
                        style={{
                            // backgroundColor: '#a8a745',
                            padding: 10,
                            borderRadius: 5,
                            marginLeft: 5,
                            flexDirection: 'row',
                            alignItems: 'center'
                        }}
                        disabled={selectedRows.length == 0}
                    >
                        <Ionicons name="trash" size={24} color={'#e64043'}/>
                        {/* <Text style={{ color: '#fff', marginLeft: 5 }}>Edit</Text> */}
                    </TouchableOpacity>
                )}
            </View>

            <PSSLDataTableHeader conf={tbconf.columns} sortBy = {sortBy} setSortBy={setSortBy} />
            <View>
                {isLoading?(
                    <View style={{ flex: 1, justifyContent: 'center', alignItems: 'center' }}>
                        <ActivityIndicator size="large" color="#0000ff" />
                        <Text>Loading data...</Text>
                    </View>
                ):(
                    data.length>0?(data.slice(from, to).map((item,indx) => (
                        <PSSLDataTableRow key={indx} item={item} columns={tbconf.columns} canDelete={allowDelete} setSelection={handleRowSelect} selectedItems={selectedRows}/>
                    ))):(
                        <View style={{ flex: 1, justifyContent: 'center', alignItems: 'center' }}>
                            <Text>No data available</Text>
                        </View>
                    )
                )}
            </View>
            
            <PSSLDataTablePagination page={page} setPage={setPage} total={totalRecords} itemsPerPage={itemsPerPage} />
            <PSSLDataTableFooter from={from} to= {to} total={data.length} itemsPerPage={itemsPerPage } itemsPerPageList={[2,5,8,10,20,{label:"All",value:-1}]} setItemsPerPage={setItemsPerPage} selected={selectedRows} />
            {(allowAdd || allowEdit ) && (
                <Modal
                    visible={showEditModal}
                    transparent={true}
                    animationType="slide"
                    onRequestClose={() => setShowEditModal(false)}
                >
                    {showEditModal && editedItem ?(
                        <PSSLDataTableEditor
                            selectedItems={selectedRows}
                            columns={tbconf.columns}
                            item={editedItem}
                            onEdit={allowEdit ? (item) => {
                                if (item !== null){
                                    const updatedData = data.map((d) => d === itemToEdite ? item : d);
                                    setData(updatedData);
                                    if(conf.onEdit){
                                        conf.onEdit(item);
                                    }
                                    if(isDao){
                                        conf.datasource?.editData(item).then(() => {
                                            console.log('Item edited successfully:', item);
                                        }).catch((error) => {
                                            console.error('Error editing item:', error);
                                        });
                                    }
                                }
                                setShowEditModal(false);
                                setEditedItem(null);
                                setItemToEdite(null);
                            } : undefined}
                        />
                    ):(
                        <PSSLDataTableEditor
                            selectedItems={selectedRows}
                            columns={tbconf.columns}
                            item={newItem}
                            onAdd={allowAdd ? (item) => {
                                try {
                                    if (item !== null){
                                        setData([...data, item]);
                                        if(conf.onAdd){
                                            conf.onAdd(item);
                                        }
                                        if(isDao){
                                            conf.datasource?.addData(item).then(() => {
                                                console.log('Item added successfully:', item);
                                            }).catch((error) => {
                                                console.error('Error adding item:', error);
                                            });
                                        }
                                    }
                                    setShowEditModal(false);
                                    setNewItem({});
                                    setEditedItem(null);
                                    setItemToEdite(null);
                                } catch (error) {
                                    console.error('Error adding item:', error);
                                    
                                }
                            } : undefined}
                        />
                    )}
                </Modal>
            )}
        </View>
    );
}

function PSSLDataTableEditor({selectedItems,columns, item, onAdd, onEdit}:{
    selectedItems: any[],
    columns: ColumnConfig[],
    item: any,
    onAdd?: (item: any) => void,
    onEdit?: (item: any) => void,
    setShowEditModal: (show: boolean) => void
}) {
    // console.log('Editing item:', item);
    // console.log('Columns:', columns);
    
    const [editedItem, setEditedItem] = React.useState({});
    React.useEffect(() => {
        if (item) {
            setEditedItem(JSON.parse(JSON.stringify(item)));
        } else {
            setEditedItem({});
        }
    }, [item]);

    return (
        <View style={{ flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: 'rgba(0,0,0,0.5)' }}>
            <View style={{ width: '80%', backgroundColor: '#fff', padding: 20, borderRadius: 10 }}>
                <Text style={{ fontSize: 18, marginBottom: 10 }}>Editor</Text>
                {columns.map((col, index) => (
                    onAdd && col.create ? (
                        <View key={index} style={{ marginBottom: 10 }}>
                            <Text>{col.label || col.data}</Text>
                            <TextInput
                                style={{ borderColor: '#ccc', borderWidth: 1, padding: 5, borderRadius: 5 }}
                                value={editedItem && editedItem[col.data] ? editedItem[col.data] : ''}
                                onChangeText={(text) => setEditedItem({ ...editedItem, [col.data]: text })}
                            />
                        </View>
                    ) : (
                        onEdit && col.edit ? (
                            <View key={index} style={{ marginBottom: 10 }}>
                                <Text>{col.label || col.data}</Text>
                                <TextInput
                                    style={{ borderColor: '#ccc', borderWidth: 1, padding: 5, borderRadius: 5 }}
                                    value={editedItem && editedItem[col.data] ? editedItem[col.data] : ''}
                                    onChangeText={(text) => setEditedItem({ ...editedItem, [col.data]: text })}
                                />
                            </View>
                        ) : null
                    )
                ))}
                <View style={{ flexDirection: 'row', justifyContent: 'flex-end', marginTop: 10 }}>
                    <TouchableOpacity onPress={() => {
                        // Save logic here
                        // console.log('Saving item:', editedItem);
                        if (onAdd) {
                            onAdd(editedItem);
                        } else if (onEdit) {
                            onEdit(editedItem);
                        }
                    }} style={{ marginRight: 10 }}>
                        <Text style={{ color: '#4CAF50', fontSize: 16 }}>Save</Text>
                    </TouchableOpacity>
                    <TouchableOpacity onPress={() => {
                        // console.log('Cancelling edit');
                        if (onAdd) {
                            onAdd(null); // Pass null to indicate cancellation
                        } else if (onEdit) {
                            onEdit(null); // Pass null to indicate cancellation
                        }
                        setEditedItem(null);
                    }} >
                        <Text style={{ color: '#f44336', fontSize: 16 }}>Cancel</Text>
                    </TouchableOpacity>
                </View>
            </View>
        </View>
    );
}

function PSSLDataTableRow({selectedItems,item, columns,canEdit = false, canDelete = false,setSelection}: {selectedItems:any[],item: any, columns: ColumnConfig[], canEdit?: boolean, canDelete?: boolean, setSelection?: (row: any) => void}) {
    const [selected, setSelected] = React.useState(false);
    const [isEditing, setIsEditing] = React.useState(false);

    const EditedItem = JSON.parse(JSON.stringify(item)); // Create a deep copy of the item for editing

    const handleChange = (evt: { target: { name: any; value: any; }; }) => {
        const { name, value } = evt.target;
        EditedItem[name] = value; // Update the copied item
        console.log('Edited Item:', EditedItem);
    }

    // console.log('Rendering row for item:', canDelete);

    React.useEffect(() => {
        if (selectedItems && selectedItems.length > 0) {
            setSelected(selectedItems.includes(item));
        } else {
            setSelected(false);
        }
    }, [selectedItems, item]);
    

    return (
        <View style={{ flexDirection: 'row', padding: 10, borderBottomWidth: 1, borderColor: '#ccc',
            backgroundColor: selected ? '#f0f8ff' : '#fff',
            cursor: 'pointer'
         }}>
            {columns.filter(x=>x.visible !== false).map((col, index) => (
                <View key={index} style={{ flex: col.flex || 1, padding: 5, alignItems: 'left', flexDirection: 'row' }}>
                    {isEditing && col.edit ?(
                        <TextInput
                        style={{ flex: 1, borderColor: '#ccc', borderWidth: 1, padding: 5, borderRadius: 5 }}
                        value={EditedItem[col.data] || ''}
                        onChangeText={(text) => handleChange({ target: { name: col.data, value: text } })}
                        />
                    ):(
                        <TouchableOpacity
                            style={{ flex: 1, alignItems: 'left', flexDirection: 'row' }}
                            onPress={() => {
                                setSelected(!selected)
                                setSelection && setSelection(item);
                            }}
                        >
                            {col.render ? (
                                col.render('view', item[col.data], item)
                            ) : (
                                <Text style={{ flex: 1, textAlign: 'left' }}>{item[col.data] || '-'}</Text> 
                            )}
                        </TouchableOpacity>
                    )}
                </View>
            )
            )}
        </View>
    );
}

function PSSLDataTableHeader({conf,sortBy,setSortBy}) {
    const handleSort = (key) => {
        if (sortBy[0] === key) {
            setSortBy([key, sortBy[1] === 'asc' ? 'desc' : 'asc']);
        } else {
            setSortBy([key, 'asc']);
        }
    };
    return (
        <View style={{ flexDirection: 'row', padding: 10, backgroundColor: '#f0f0f0' }}>
            {conf && conf.filter(x=>x.visible !== false).map((col, index) => (
                <TouchableOpacity
                    key={index}
                    style={{ flex: col.flex || 1, padding: 5, alignItems: 'center',flexDirection: 'row',}}
                    onPress={() => col.sortable !== false && handleSort(col.data)}
                >
                    <Text style={{ fontWeight: 'bold' }}>{col.label}</Text>
                    {col.sortable !== false && (
                        <Text style={{ fontSize: 12, color: '#888' }}>
                            {sortBy[0] === col.data ? (sortBy[1] === 'asc' ? '↑' : '↓') : ''}
                        </Text>
                    )}
                </TouchableOpacity>
            ))}
        </View>
    );
}

function PSSLDataTableFooter({from, to, total, itemsPerPage, itemsPerPageList, setItemsPerPage, selected}) {
    return (
        <View style={{ flexDirection: 'row', padding: 10, justifyContent: 'space-between' }}>
            <View style={{ flexDirection: 'row', alignItems: 'center' }}>
                <Text>Showing {from + 1} - {to} of {total} items</Text>
                { selected && selected.length > 0 && (
                    <Text> (Selected {selected.length} rows)</Text>
                )}
            </View>
            <PSSLDataTableItemsPerPageSelector 
                itemsPerPageList={itemsPerPageList} 
                itemsPerPage={itemsPerPage} 
                setItemsPerPage={setItemsPerPage}
            />
        </View>
    );
}

function PSSLDataTableItemsPerPageSelector({ itemsPerPageList, itemsPerPage, setItemsPerPage }) {
    const [open, setOpen] = React.useState(false);
    const [items, setItems] = React.useState([]);
    React.useEffect(() => {
        let its = [];
        itemsPerPageList.forEach((item) => {
            if( typeof item === 'number' ) {
                its.push({ label: item.toString(), value: item });
            } else if( typeof item === 'string' ) {
                its.push({ label: item, value: item });
            }else if( typeof item === 'object' && item.label && item.value ) {
                its.push(item);
            }
        }
        );
        setItems(its);
    }, [itemsPerPageList]);
    return (
        <View style={{ flexDirection: 'row', alignItems: 'center' }}>
            <Text>Rows per page:</Text>
            <DropDownPicker
                open={open}
                value={itemsPerPage}
                items={items}
                setOpen={setOpen}
                setValue={setItemsPerPage}
                setItems={setItems}
                containerStyle={{ width: 100, marginLeft: 2}}
                labelStyle={{margin:0, padding: 0,minHeight: '20px'}}
                listItemContainerStyle={{ padding: 0, margin: 0, height: '20px' }}
                listItemLabelStyle={{ padding: 0, margin: 0, minHeight: '20px' }}
                selectedItemContainerStyle={{ padding: 0, margin: 0, height: '20px' }}
                selectedItemLabelStyle={{ padding:0, margin:0, height: '20px'}}
                style={{ minHeight: '25px', borderColor: '#ccc', borderWidth: 1, borderRadius: 5 }}
            />
        </View>
    );
}

function PSSLDataTablePagination({ page, setPage, total, itemsPerPage }) {
    let numberOfPages = Math.ceil(total / itemsPerPage);
    if (numberOfPages < 1) {
        numberOfPages = 1;
    }
    const [currentPage, setCurrentPage] = React.useState(page +1);

    const handleChange = (evt)=>{
        const newPage = parseInt(evt.target.value, 10) - 1;
        if (newPage >= 0 && newPage < numberOfPages) {
            setPage(newPage);
            setCurrentPage(newPage + 1);
        }
    }

    return (
        <View style={{ flexDirection: 'row', justifyContent: 'space-between', padding: 10 }}>
            <View style={{ flex:1}}></View>
            <View style={{ flexDirection: 'row', alignItems: 'center', justifyContent: 'center' }}>
                <Button onPress={() => setPage(Math.max(0, page - 1))} disabled={page === 0} title='<' />
                <Text style={{margin:'3px'}}>Page {page+1} of {numberOfPages}</Text>
                <Button onPress={() => setPage(Math.min(numberOfPages - 1, page + 1))} disabled={page === numberOfPages - 1} title='>' />
            </View>
        </View>
    );
}

