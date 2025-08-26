class BaseModal
{
	show(){
		this.modal.classList.add("show");
		this.modal.dispatchEvent(new CustomEvent("modal-shown"));
	}
	hide(){
		this.modal.classList.remove("show")
		this.modal.dispatchEvent(new CustomEvent("modal-hidden"));
	}
	destroy(){
		this.modal.parentElement.removeChild(this.modal);
		this.modal.dispatchEvent(new CustomEvent("modal-destroyed"));
	}
	addEventListener(evt,fxn){
		this.modal.addEventListener(evt,fxn);
	}
}
class Modal extends BaseModal
{
	constructor({title='',body='',footer=''}={}){
		super();
		this.modal=document.createElement("div");
		this.modal.classList.add("modal");
		let that=this;
		this.modal.innerHTML=`<div class="modal-content">
			<div class="modal-header">
				`+title+`
				<div class="close">&times;</div>
			</div>
			<div class="modal-body">
				`+body+`
			</div>
			<div class="modal-footer">
				`+footer+`
			</div>
		</div>`;
		document.body.appendChild(this.modal);
		this.modal.querySelector(".close").addEventListener("click",function(){
			that.hide();
		});
	}
}
class ModalFullScreen extends BaseModal
{
	constructor({title='',body='',footer=''}={}){
		super();
		this.modal=document.createElement("div");
		this.modal.classList.add("modal");
		let that=this;
		this.modal.innerHTML=`<div class="modal-content fullscreen">
			<div class="modal-header">
				`+title+`
				<div class="close">&times;</div>
			</div>
			<div class="modal-body">
				`+body+`
			</div>
			<div class="modal-footer">
				`+footer+`
			</div>
		</div>`;
		document.body.appendChild(this.modal);
		this.modal.querySelector(".close").addEventListener("click",function(){
			that.hide();
		});
	}
}
class ModalWait extends BaseModal
{
	constructor(msg='Please wait.............'){
		super();
		this.modal=document.createElement("div");
		this.modal.classList.add("modal");
		let that=this;
		this.modal.innerHTML=`<div class="v-middle text-light h1">
			`+msg+`
		</div>`;
		this.modal.style.zIndex="1050";
		document.body.appendChild(this.modal);
	}
}

let waitdialog;
window.addEventListener("load",function(){
	waitdialog = new ModalWait();
});