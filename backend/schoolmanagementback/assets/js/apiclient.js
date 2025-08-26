class APIClient
{
	constructor(options){
		let that=this;
		this.username=options.username || null;
		this.password=options.password || null;
		this.apikey=options.apikey || null;
		this.baseurl=options.base || "";
		this.authserver=this.baseurl;
		this.credserver=options.credServer || null;
	}
	async post(url,data,output,callback,options){
		if(this.token === undefined || this.tokenExpired()){
			await this.authenticate();
		}
		let rurl=this.baseurl+url+"&out="+output;
		let that=this;
		fetch(rurl,{
			body:data,
			method:"post",
			headers: new Headers({
		        'Authorization': "Bearer "+that.token 
		    })
		})
		.then(res=>res.text())
		.then(response=>{
			if(output === "xml"){
				//console.log(response);
				if (response.getElementsByTagName('error').length>0 && response.getElementsByTagName('error')[0].childNodes.length>0) {
					alert(response.getElementsByTagName('error')[0].childNodes[0].nodeValue);
				}else{
					if (callback !== undefined && callback !== null) {
						callback(response);
					}else{
						//console.log(response);
					}
				}
			}else if(output === "text"){
				callback(response);
			}else{
				//console.log(response);
				try{
					response=JSON.parse(response);
					if (callback !== undefined && callback !== null) {
						callback(response);
					}else{
						if (response.error && response.error.length>0) {
							alert(response.error);
						}else{
							//console.log(response);
						}
					}
				}catch(err){
					if (callback !== undefined && callback !== null) {
						callback({error:err.toString()});
					}else{
						alert(response.error);
					}
				}
				
			}
		})
		.catch(err=>console.error(err));
	}
	async get(url,output,callback,options){
		if(this.token === undefined || this.tokenExpired()){
			await this.authenticate();
		}
		let rurl=this.baseurl+url+"&out="+output;
		let that=this;
		// console.log("API: GET "+rurl);
		fetch(rurl,{
			method:"get",
			headers: new Headers({
		        'Authorization': "Bearer "+that.token 
		    })
		})
		.then(res=>res.text())
		.then(response=>{
			if(output === "xml"){
				//console.log(response);
				if (response.getElementsByTagName('error').length>0 && response.getElementsByTagName('error')[0].childNodes.length>0) {
					alert(response.getElementsByTagName('error')[0].childNodes[0].nodeValue);
				}else{
					if (callback !== undefined && callback !== null) {
						callback(response);
					}else{
						//console.log(response);
					}
				}
			}else if(output === "text"){
				callback(response);
			}else{
				//console.log(response);
				response=JSON.parse(response);
				if (callback !== undefined && callback !== null) {
					callback(response);
				}else{
					if (response.error && response.error.length>0) {
						alert(response.error);
					}else{
						console.log(response);
					}
				}
				
			}
		})
		.catch(err=>console.error(err));
	}
	async authenticate(){
		let rurl=new FormData();
		if (this.username !== null && this.password !== null) {
			rurl.append("username",username);
			rurl.append("password",password);
		}else if(this.credserver !== null){
			let cred=await fetch(this.credserver);
			cred=await cred.json();
			// console.log(cred);
			rurl.append("username",cred.username);
			rurl.append("password",cred.password);
		}
		//console.log(rurl);
		let authresult=await fetch(this.authserver+"?target=auth&action=login",{body:rurl,method:'post'});
		authresult=await authresult.json();
		if(authresult.error.length>0){
			alert("API Client Error: "+authresult.error)
		}else{
			this.token=authresult.token;
		}
	}
	tokenExpired(){
		let tokenparts=this.token.split(".");
		// console.log(tokenparts);
		let exp=atob(tokenparts[3]);
		let dat=new Date();
		return Math.floor(dat.getTime()/1000)>parseInt(exp);
	}
}