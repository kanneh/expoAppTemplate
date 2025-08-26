const THEMECOLOR = "#29156b";
const THEMEFORECOLOR = "#eeeeee";

function Counter(props){
    let mstyle = {
        border:"1px solid "+THEMECOLOR,
        display:"inline-block",
        margin:"5px 10px 5px 5px",
        width:""
    }
    props.style = props.style || {};
    mstyle = {...mstyle,...props.style};
    return `<div style="border:${mstyle.border};display:${mstyle.display};margin:${mstyle.margin};width:${mstyle.width};">
        ${Title(props.title)}
        ${CounterBody(props.body)}
    </div>`;
}
function CounterBody(props){
    let mstyle = {
        background:"",
        color:"",
        padding:"20px 10px",
        textAlign:"center"
    }
    props.style = props.style || {};
    mstyle = {...mstyle,...props.style};

    return `<div style="background-color:${mstyle.background};color:${mstyle.color};padding:${mstyle.padding};text-align:${mstyle.textAlign};">${props.text}</div>`;
}
function Title(props){
    let mstyle = {
        background:THEMECOLOR,
        color:THEMEFORECOLOR,
        padding:"10px",
        textAlign:"center"
    }
    props.style = props.style || {};
    mstyle = {...mstyle,...props.style};

    return `<div style="background-color:${mstyle.background};color:${mstyle.color};padding:${mstyle.padding};text-align:${mstyle.textAlign};">${props.text}</div>`;
}