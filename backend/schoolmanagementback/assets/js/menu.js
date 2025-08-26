let isAdmin = false;
let currentUser = {};

window.addEventListener("load",function(){
	$("#menu").metisMenu();
	window.dispatchEvent(new CustomEvent("menucreated"))
});
function hasPermission(prms,prm){
	return prms.indexOf(prm) !== -1 || isAdmin;
}

function createICTMenu(roles) {
	if(hasPermission(roles,"assets-useradmin")){
		let mnp=document.createElement("li");
		mnp.classList.add("mega-menu");
		mnp.classList.add("mega-menu-sm");
		mnp.innerHTML=`
		<a class="has-arrow" href="javascript:void()" aria-expanded="false">
	        <i class="fa fa-cloud menu-icon"></i><span class="nav-text">ICT</span>
	    </a>
	    <ul aria-expanded="false">
	        ${hasPermission(roles,"assets-useradmin")?createICTAssetMenu(roles):""}
	    </ul>`;
		document.querySelector("#menu").appendChild(mnp);
	}
}

function createICTAssetMenu(roles) {
	return `<li>
		<a class="has-arrow" href="javascript:void()" aria-expanded="false">
		    <i class="fa fa-database menu-icon"></i><span class="nav-text">Assets</span>
		</a>
		<ul aria-expanded="false">
			${hasPermission(roles,"assets-useradmin")?`<li>
				<a href="/app/users/index.html">Users</a>
			</li>`:""}
		</ul>
	</li>`;
}

function createResourcesMenu(roles) {
	if(hasPermission(roles,"useradmin")){
		let mnp=document.createElement("li");
		mnp.classList.add("mega-menu");
		mnp.classList.add("mega-menu-sm");
		mnp.innerHTML=`
		<a class="has-arrow" href="javascript:void()" aria-expanded="false">
	        <i class="fa fa-gears menu-icon"></i><span class="nav-text">Adminstration</span>
	    </a>
	    <ul aria-expanded="false">
	        ${hasPermission(roles,"useradmin")?`<li><a href="/app/users/index.html">Users</a></li>`:""}
	        ${hasPermission(roles,"taxcalendar")?`<li><a href="/app/taxcalendar/index.html">Tax Calendar</a></li>`:""}
	        ${hasPermission(roles,"taxlaws")?`<li><a href="/app/taxlaws/">Tax Laws</a></li>`:""}
	        ${hasPermission(roles,"policies")?`<li><a href="/app/policies/index.html">Other Laws & Regulations</a></li>`:""}
	        ${hasPermission(roles,"faqs")?`<li><a href="/app/faqs/index.html">Step by Step Guides</a></li>`:""}
	    </ul>`;
		document.querySelector("#menu").appendChild(mnp);
	}
}
