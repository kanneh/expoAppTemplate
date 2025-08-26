class Calender
{
	constructor({year=(new Date()).getFullYear(),events=[],weekstart=0}={}){
		this.year=year;
		this.events=events;
		// this.events.push(new CalenderEvent());
		// this.events.push(new CalenderEvent({day:15,title:"PAYE DUE"}));
		// this.events.push(new CalenderEvent({day:31,month:[2,11],title:"CIT DUE"}));
		// this.events.push(new CalenderEvent({day:30,month:[5,8],title:"CIT DUE"}));
		this.weekstart=weekstart;
		this.months=[];
		this.monthNames=['January','February','March','April','May','June','July','August','September','October','November','December'];
		for (var i = 0; i < 12; i++) {
			this.months.push(new CalenderMonth({calender:this,month:i}));
		}
	}
	getEvents(){
		return this.events;
	}
	addEvent(ev){
		this.events.push(ev);
	}
	draw(panel){
		panel.innerHTML="";

		let cldpanel=document.createElement("div");
		// cldpanel.classList.add("card");
		panel.appendChild(cldpanel);

		let cldtitle=document.createElement("div");
		cldtitle.innerText="Tax Calender "+this.year;
		cldtitle.classList.add("text-center");
		cldtitle.classList.add("h1");
		cldtitle.classList.add("mb-3");
		cldpanel.appendChild(cldtitle);
		
		let monthspanel=document.createElement("div");
		monthspanel.style.display="block";
		monthspanel.classList.add("text-center");
		cldpanel.appendChild(monthspanel);

		this.months.forEach(mn=>mn.draw(monthspanel));
		this.events.forEach(ev=>{
			if(ev.month === 'every'){
				this.months.forEach(mn=>mn.markEvent(ev));
			}else if(typeof ev.month == 'object'){
				ev.month.forEach(mm=>this.months[mm].markEvent(ev));
			}
		});
	}
}
class CalenderEvent
{
	constructor({day=15,month='every',title="GST Returns",detail="",notifications=[]}={}){
		this.day=day || 1;
		this.month=month || "every";
		this.title=title;
		this.detail=detail;
		this.notifications=notifications;
	}
}
class CalenderNotification
{
	constructor({date=(new Date()),email="",phone=""}={}){
		this.date=date;
		this.email=email;
		this.phone=phone;
	}
}

class CalenderMonth
{
	constructor({calender=calender,month=1}={}){
		this.calender=calender;
		this.month=month;
		this.days=[];
		let lastDate=new Date(calender.year,month+1,0);
		for (var i = 1; i < parseInt(lastDate.getDate())+1; i++) {
			this.days.push(new CalenderDay({date:new Date(calender.year,month,i)}));
		}
	}
	draw(panel){
		let monthpanel=document.createElement("div");
		monthpanel.style.display="inline-block";
		monthpanel.style.margin="10px";
		panel.appendChild(monthpanel);

		let mntitle=document.createElement("div");
		mntitle.innerText=calender.monthNames[this.month];
		monthpanel.appendChild(mntitle);
		mntitle.classList.add("h3");
		mntitle.classList.add("mb-2");
		mntitle.classList.add("text-center");

		let dayspanel=document.createElement("div");
		monthpanel.appendChild(dayspanel);
		dayspanel.innerHTML=`<table class="table">
		<thead>
			<tr>
				<th>Sun</th>
				<th>Mon</th>
				<th>Tue</th>
				<th>Wed</th>
				<th>Thu</th>
				<th>Fri</th>
				<th>Sat</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
			</tr>
			<tr>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
			</tr>
			<tr>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
			</tr>
			<tr>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
			</tr>
			<tr>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
			</tr>
			<tr>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
				<td style="border: none"></td>
			</tr>
		</tbody>
		</table>`;

		let startat = this.days[0].date.getDay();
		let wdays=6-startat+1;
		let rows=dayspanel.querySelector("table").querySelector("tbody").querySelectorAll("tr");
		for (var i = 0; i < wdays; i++) {
			let dd=this.days[i].date;
			rows[0].children[dd.getDay()].innerHTML=`<div class="text-center">${dd.getDate()}</div>`;
			this.days[i].element=rows[0].children[dd.getDay()];
		}
		for (var i = wdays; i < wdays+7; i++) {
			let dd=this.days[i].date;
			rows[1].children[dd.getDay()].innerHTML=`<div class="text-center">${dd.getDate()}</div>`;
			this.days[i].element=rows[1].children[dd.getDay()];
		}
		for (var i = wdays+7; i < wdays+14; i++) {
			let dd=this.days[i].date;
			rows[2].children[dd.getDay()].innerHTML=`<div class="text-center">${dd.getDate()}</div>`;
			this.days[i].element=rows[2].children[dd.getDay()];
		}
		if(this.days.length>wdays+28){
			for (var i = wdays+14; i < wdays+21; i++) {
				let dd=this.days[i].date;
				rows[3].children[dd.getDay()].innerHTML=`<div class="text-center">${dd.getDate()}</div>`;
				this.days[i].element=rows[3].children[dd.getDay()];
			}
			for (var i = wdays+21; i < wdays+28; i++) {
				let dd=this.days[i].date;
				rows[4].children[dd.getDay()].innerHTML=`<div class="text-center">${dd.getDate()}</div>`;
				this.days[i].element=rows[4].children[dd.getDay()];
			}
			for (var i = wdays+28; i < this.days.length; i++) {
				let dd=this.days[i].date;
				rows[5].children[dd.getDay()].innerHTML=`<div class="text-center">${dd.getDate()}</div>`;
				this.days[i].element=rows[5].children[dd.getDay()];
			}
		}else if(this.days.length>wdays+21){
			for (var i = wdays+14; i < wdays+21; i++) {
				let dd=this.days[i].date;
				rows[3].children[dd.getDay()].innerHTML=`<div class="text-center">${dd.getDate()}</div>`;
				this.days[i].element=rows[3].children[dd.getDay()];
			}
			for (var i = wdays+21; i < this.days.length; i++) {
				let dd=this.days[i].date;
				rows[4].children[dd.getDay()].innerHTML=`<div class="text-center">${dd.getDate()}</div>`;
				this.days[i].element=rows[4].children[dd.getDay()];
			}
			rows[5].parentElement.removeChild(rows[5]);
		}else{
			for (var i = wdays+14; i < this.days.length; i++) {
				let dd=this.days[i].date;
				rows[3].children[dd.getDay()].innerHTML=`<div class="text-center">${dd.getDate()}</div>`;
				this.days[i].element=rows[3].children[dd.getDay()];
			}
			rows[5].parentElement.removeChild(rows[5]);
			rows[4].parentElement.removeChild(rows[4]);
		}

	}
	markEvent(event){
		let evday=this.days[event.day - 1];
		evday.markEvent(event);
	}
}

class CalenderDay
{
	constructor({date=(new Date()),className="btn btn-light"}){
		this.date=date;
		this.className=className;
		this.events=[];
	}
	markEvent(ev){
		this.events.push(ev);
		this.element.children[0].classList.add("text-danger");
		this.element.children[0].style.border="1px solid";
		this.element.children[0].style.borderRadius="50%";
		this.element.style.cursor="pointer";
		let str="";
		this.events.forEach(eve=>str+=eve.title+", ");
		str=str.substring(0,str.length - 2);
		this.element.setAttribute("title",str);
		let that = this;
		var showEvents = function(){
			let str="The following tax(es) are due:\n";
			that.events.forEach(eve=>str+=eve.title+"\n"+eve.detail+"\n\n");
			alert(str);
		}
		this.element.onclick = showEvents;
	}
}
