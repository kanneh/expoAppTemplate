var MyDateField = function(config) {
    jsGrid.Field.call(this, config);
};
 
MyDateField.prototype = new jsGrid.Field({
 
    css: "date-field",            // redefine general property 'css'
    align: "right",              // redefine general property 'align'
 
    myCustomProperty: "foo",      // custom property
 
    sorter: function(date1, date2) {
        return new Date(date1) - new Date(date2);
    },
 
    itemTemplate: function(value) {
        return new Date(value).toDateString();
    },
 
    insertTemplate: function(value) {
        return this._insertPicker = $(`<input>`).attr(`type`,"date"). val((new Date(value)).toISOString());
    },
 
    editTemplate: function(value) {
        return this._editPicker = $(`<input>`).attr(`type`,"date"). val((new Date(value)).toISOString());
    },
 
    insertValue: function() {
        return this._insertPicker.val();
    },
 
    editValue: function() {
        return this._editPicker.val();
    }
});
 
jsGrid.fields.date = MyDateField;

var MyPasswordField = function(config) {
    jsGrid.Field.call(this, config);
};
 
MyPasswordField.prototype = new jsGrid.Field({
 
    css: "date-field",            // redefine general property 'css'
    align: "left",              // redefine general property 'align'
 
 
    sorter: function(v1,v2) {
        return new v1 - v2;
    },
 
    itemTemplate: function(value) {
        return value;
    },
 
    insertTemplate: function(value) {
        return this._insertPicker = $(`<input>`).attr(`type`,"password"). val(value);
    },
 
    editTemplate: function(value) {
        return this._editPicker = $(`<input>`).attr(`type`,"password"). val(value);
    },
 
    insertValue: function() {
        return this._insertPicker.val();
    },
 
    editValue: function() {
        return this._editPicker.val();
    }
});
 
jsGrid.fields.password = MyPasswordField;

var MyDecimalField = function(config) {
    jsGrid.Field.call(this, config);
};
 
MyDecimalField.prototype = new jsGrid.Field({
 
    css: "decimal-field",            // redefine general property 'css'
    align: "right",              // redefine general property 'align'
 
 
    sorter: function(v1, v2) {
        return v1-v2;
    },
 
    itemTemplate: function(value) {
        return parseFloat(value.toString()).toFixed(parseInt(this.step));
    },
 
    insertTemplate: function(value) {
        return this._insertControl = $(`<input>`).attr(`type`,"number").attr(`step`,1/(10**parseInt(this.step))). val(value);
    },
 
    editTemplate: function(value) {
        return this._editControl = $(`<input>`).attr(`type`,"number").attr(`step`,1/(10**parseInt(this.step))). val(value);
    },
 
    insertValue: function() {
        return this._insertControl.val();
    },
 
    editValue: function() {
        return this._editControl.val();
    }
});
 
jsGrid.fields.decimal = MyDecimalField;

var MyFileField = function(config) {
    jsGrid.Field.call(this, config);
};
 
MyFileField.prototype = new jsGrid.Field({
 
    css: "file-field",            // redefine general property 'css'
    align: "left",              // redefine general property 'align'
 
 
    sorter: function(v1, v2) {
        return v1-v2;
    },
 
    itemTemplate: function(value) {
        return value;
    },
 
    insertTemplate: function(value) {
        return this._insertControl = $(`<input>`).attr(`type`,"file");
    },
 
    editTemplate: function(value) {
        return this._editControl = $(`<input>`).attr(`type`,"file").attr(`placehoder`,"Select new file to change the previous");
    },
 
    insertValue: function() {
        log(this._insertControl[0]);
        log(this._insertControl[0].files[0]);
        return this._insertControl[0].files.length>0?this._insertControl[0].files[0]:"";
    },
 
    editValue: function() {
        return this._editControl.files;
    }
});
 
jsGrid.fields.file = MyFileField;

var MyMultiCheckBox = function(config) {
    jsGrid.Field.call(this, config);
};
 
MyMultiCheckBox.prototype = new jsGrid.Field({
 
    css: "decimal-field",            // redefine general property 'css'
    align: "left",              // redefine general property 'align'
 
 
    sorter: function(v1, v2) {
        return "";
    },
 
    itemTemplate: function(value) {
        value = value || [];
        let result = [];
        this.items.forEach(it=>{
            if(value.indexOf(it[this.valueField]) !== -1){
                result.push(it[this.textField]);
            }
        })
        return result.join(", ");
    },
 
    insertTemplate: function(value) {
        value = value || [];
        // log(this.items)
        return this._insertControl = $(`<div style="max-height:200px;overflow-y:auto;text-align:left;">`).html(this.items.map(it=>`<div><input type="checkbox" value="${it[this.valueField]}" ${value.indexOf(it[this.valueField])>-1?"checked":""}>${it[this.textField]}</div>`).join(""));
    },
 
    editTemplate: function(value) {
        value = value || [];
        return this._editControl = $(`<div style="max-height:200px;overflow-y:auto;text-align:left;">`).html(this.items.map(it=>`<div><input type="checkbox" value="${it[this.valueField]}" ${value.indexOf(it[this.valueField])>-1?"checked":""}>${it[this.textField]}</div>`).join(""));
    },
 
    insertValue: function() {
        let result=[];
        $.each(this._insertControl.find("input"),function(i,inp){
            if(inp.checked){
                result.push(inp.value);
            }
        })
        // log(result);
        return result;
    },
 
    editValue: function() {
        let edresult=[];
        $.each(this._editControl.find("input"),function(i,inp){
            if(inp.checked){
                edresult.push(inp.value);
            }
        })
        // log(edresult);
        return edresult;
    }
});
 
jsGrid.fields.multicheckbox = MyMultiCheckBox;