class AutoComplete
{
	constructor({selector=document,items=[],multi=false,textField=null,valueField=null,onselect=null,onremove=null,joinstr=", ",prevalues = []}={}){
		let selvalues = [];
		this.onselect = onselect;
		this.onremove = onremove;
		this.items = items;
		let that = this;
		let getValue = function(returnType='string'){
			if (returnType !== 'string') {
				return selvalues;
			}
			let result = selvalues;
			if (result !== undefined && result !== null) {
				if (valueField !== null) {
					result = result.map(rs=>rs[valueField]);
				}else if (textField !== null) {
					result = result.map(rs=>rs[textField]);
				}
			}else{
				result = [];
			}
			return result.join(joinstr);
		}
		this.get = getValue;
		if(typeof selector == 'string'){
			selector = document.querySelector(selector);
		}
        let selectorControl = document.createElement("input");
        selectorControl.type = selector.type;
        selectorControl.className = selector.className;
        selector.type="hidden";
        selector.parentElement.insertBefore(selectorControl,selector);

		let selectableItems=this.items;
		if (textField !== null) {
			selectableItems = selectableItems.map(it=>it[textField]);
		}
		selectableItems.sort();
		// log(selector);
		let suggestpanel=document.createElement("div");
		suggestpanel.style.width=selectorControl.offsetWidth + "px";
		suggestpanel.style.zIndex="1025";
		suggestpanel.style.opacity="1";
		suggestpanel.style.padding="0 10px 10px 10px";
		suggestpanel.style.backgroundColor="#fff";
		suggestpanel.style.color="#000";
		suggestpanel.style.display="none";
		suggestpanel.style.position="absolute";
		selector.after(suggestpanel);
		if (typeof prevalues === 'string') {
			prevalues=prevalues.toString().split(joinstr);
		}else if (typeof prevalues === 'number') {
			prevalues=[prevalues];
		}
		let removeSelectedItem = function(){
			let dv = this.parentElement;
			dv.removeChild(dv.children[0]);
			let nvls=[];
			let removedItem=null;
			selvalues.forEach(sv=>{
				let msv=textField !== null?sv[textField]:sv;
				if(msv !== dv.innerText){
					nvls.push(sv);
				}else{
					removedItem=sv;
				}
			});
			selvalues=nvls;
			if(onremove !== null){
				onremove(removedItem);
			}
			selectableItems.push(dv.innerText);
			selectableItems.sort();
			dv.parentElement.removeChild(dv);
			suggestpanel.style.top=selector.offsetTop + selector.offsetHeight + "px";
		}
		log(prevalues);
		if(prevalues !== null && prevalues.length > 0){
			// log(prevalues);
			if(!!multi){
				if (valueField) {
					prevalues = this.items.filter(it=>prevalues.indexOf(it[valueField]) !== -1);
				}else{
					prevalues = this.items.filter(it=>prevalues.indexOf(it) !== -1);
				}
				selvalues=prevalues;
				let pretxt = selvalues.map(x=>textField !== null?x[textField]:x);
				let nset=[];
				selectableItems.forEach(sl=>{
					if(pretxt.indexOf(sl) === -1){
						nset.push(sl);
					}
				});
				selectableItems=nset;
				pretxt.forEach(pt=>{
					let dv=document.createElement("div");
					dv.innerText=pt;
					dv.style.cursor="pointer";
					dv.style.display="inline-block";
					dv.style.padding="5px";
					dv.style.margin="5px";
					dv.style.border="1px solid";
					dv.style.borderRadius="2px";
					selectorControl.parentElement.insertBefore(dv,selectorControl);
					suggestpanel.style.top=selectorControl.offsetTop + selectorControl.offsetHeight + "px";
					let cspn=document.createElement("span");
					cspn.innerText="x";
					dv.appendChild(cspn);
					cspn.style.color="red";
					cspn.style.paddingLeft="10px";
					cspn.addEventListener("click",removeSelectedItem)
				})
				if(selector.tagName.toLowerCase() == 'input'){
					if(textField){
						selector.value = getValue();
					}else{
						selector.value = getValue();
					}
				}else{
					if(textField){
						selector.innerText = getValue();
					}else{
						selector.innerText = getValue();
					}
				}
			}else{
				if (valueField) {
					prevalues  = this.items.find(x=>x[valueField].toString() === prevalues[0].toString())
				}else{
					prevalues = this.items.find(x=>x.toString()==prevalues[0].toString());
				}
				log(prevalues);
				selvalues = prevalues?[prevalues]:[];
				log(selvalues);
				if(selector.tagName.toLowerCase() == 'input'){
					if(textField){
						selector.value = getValue();
						selectorControl.value = prevalues?prevalues[textField]:"";
					}else{
						selector.value = getValue();
						selectorControl.value = prevalues;
					}
				}else{
					if(textField){
						selectorControl.innerText = prevalues?prevalues[textField]:"";
						selector.innerText = getValue();
					}else{
						selector.innerText = getValue();
						selectorControl.innerText = prevalues;
					}
				}
			}
		}
		var handleInput = function(){
			// log(that);
			let suitems;
			if(this.value == ""){
				if(!multi){
					selvalues = [];
				}
				suitems=selectableItems;
			}else{
				suitems=selectableItems.filter(x=>x.toString().toLowerCase().startsWith(this.value.toString().toLowerCase()) || x.toString().toLowerCase().indexOf(this.value.toString().toLowerCase()) !== -1);
				if(suitems.length == 0){
					selectorControl.style.borderColor="red";
					suggestpanel.style.display="none";
					return;
				}
			}
			
			selectorControl.style.borderColor="";
			suggestpanel.innerHTML="";
			let _that=this;
			let suggestClicked=function(){
				let dv=this;
				if(multi){
					dv.removeEventListener("click",suggestClicked);
					let selecteditem = textField !== null?that.items.find(x=>x[textField] == dv.innerText):dv.innerText;
					selvalues.push(selecteditem);
					let nits=[];
					selectableItems.forEach(it=>{
						if(it !== dv.innerText){
							nits.push(it);
						}
					});
					selectableItems=nits;
					dv.style.display="inline-block";
					dv.style.padding="5px";
					dv.style.margin="5px";
					dv.style.border="1px solid";
					dv.style.borderRadius="2px";
					selectorControl.parentElement.insertBefore(dv,selectorControl);
					suggestpanel.style.top=selectorControl.offsetTop + selectorControl.offsetHeight + "px";
					let cspn=document.createElement("span");
					cspn.innerText="x";
					dv.appendChild(cspn);
					cspn.style.color="red";
					cspn.style.paddingLeft="10px";
					cspn.addEventListener("click",removeSelectedItem)
					if (that.onselect !== null) {
						that.onselect(selecteditem);
					}
					if(selector.tagName.toLowerCase() == 'input'){
						if(textField){
							selector.value = getValue();
						}else{
							selector.value = getValue();
						}
					}else{
						if(textField){
							selector.innerText = getValue();
						}else{
							selector.innerText = getValue();
						}
					}
					return;
				}
				let selecteditem = textField !== null?that.items.find(x=>x[textField] == dv.innerText):dv.innerText;
				selvalues=[selecteditem];
				if (that.onselect !== null) {
					that.onselect(selecteditem);
				}
				_that.value = dv.innerText;
				suggestpanel.style.display="none";
				if(selector.tagName.toLowerCase() == 'input'){
					if(textField){
						selector.value = getValue();
					}else{
						selector.value = getValue();
					}
				}else{
					if(textField){
						selector.innerText = getValue();
					}else{
						selector.innerText = getValue();
					}
				}
			}
			suitems.forEach(sit=>{
				let dv = document.createElement("div");
				dv.innerText=sit;
				dv.style.cursor="pointer";
				dv.style.whiteSpace="nowrap";
				suggestpanel.appendChild(dv);
				dv.addEventListener("click",suggestClicked)
			})
			suggestpanel.style.display="block";
		}
		selectorControl.addEventListener("input",handleInput);
		selectorControl.addEventListener("focus",handleInput);

		var handleBlur = function(){
			setTimeout(function(){
				suggestpanel.style.display="none";
				selectorControl.style.borderColor="";
			},1000);
		}

		selectorControl.addEventListener("blur",handleBlur)

		this.destroy = function(){
			selectorControl.removeEventListener("input",handleInput);
			selectorControl.removeEventListener("focus",handleInput);
			selectorControl.removeEventListener("blur",handleBlur)
		}
	}
}