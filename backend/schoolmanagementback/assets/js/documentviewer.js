class DocumentViewer
{
	constructor({url=null,title="Document Viewer"}={}){
		if(url !== null){
			let prts=url.split('.');
			this.title=title;
			switch(prts[prts.length - 1]){
				default:
					this.elem=`<object data="${url}" style="width:100%;height:calc(100% - 10px);">
					<a href="${url}" download>Download</a>
					</object>`;
					break;
				case "png":
					let img = new Image();
					img.src=url;
					let that=this;
					this.elem=img.outerHTML;
					img.addEventListener("load",function(){
						let bw = window.innerWidth / this.width;
						let bh = window.innerHeight / this.height;

						// that.elem=`<embed src="${url}" style="${bw<bh?`width:100%;`:`height:calc(100% -  25px);`}"></embed><div><a href="${url}" download="${title}">Download</a></div>`;
						// that.show();
					})
					break;
			}
			this.show();
		}
	}
	show(){
		let vmodal = new ModalFullScreen({body:this.elem,title:this.title});
		log("showing");
		vmodal.show();
		vmodal.addEventListener("modal-hidden",function(){
			event.stopPropagation();
			vmodal.destroy();
		});
	}
}