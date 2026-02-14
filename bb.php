<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Valentine 💖</title>

<style>
/* Body and Night Sky */
body {
    margin:0;
    padding:0;
    overflow:hidden;
    font-family:'Segoe UI',sans-serif;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    background:black;
    color:white;
}

/* Stars */
.star {
    position:absolute;
    width:2px;
    height:2px;
    background:white;
    border-radius:50%;
    opacity:0.8;
    animation:twinkle 2s infinite alternate;
}
@keyframes twinkle { 0%{opacity:0.2;} 100%{opacity:1;} }

/* Heart */
.container{
    position:relative;
    width:90%;
    max-width:300px;
}
.heart{
    position:relative;
    width:80%;
    max-width:220px;
    padding-top:80%;
    margin:auto;
    background:red;
    transform:rotate(-45deg);
    animation:beat 1s infinite;
    box-shadow:0 0 40px #ff1a75;
    border-radius:10%;
}
.heart:before,
.heart:after{
    content:"";
    position:absolute;
    width:100%;
    height:100%;
    background:red;
    border-radius:50%;
}
.heart:before{ top:-50%; left:0;}
.heart:after{ left:50%; top:0;}
.heart-text{
    position:absolute;
    width:100%;
    transform:rotate(45deg);
    top:35%;
    font-size:6vw;
    font-weight:bold;
}

/* Heart beat */
@keyframes beat{
    0%{transform:rotate(-45deg) scale(1);}
    50%{transform:rotate(-45deg) scale(1.2);}
    100%{transform:rotate(-45deg) scale(1);}
}

/* Typing text */
.typing{
    margin-top:20px;
    font-size:5vw;
    white-space:nowrap;
    overflow:hidden;
    border-right:3px solid white;
    width:0;
    animation:typing 4s steps(30,end) forwards,blink 0.7s infinite;
}
@keyframes typing{
    from{width:0;} to{width:100%;}
}
@keyframes blink{50%{border-color:transparent;}}

/* Buttons */
button{
    margin-top:20px;
    padding:10px 20px;
    font-size:4vw;
    border:none;
    border-radius:25px;
    background:white;
    color:#ff0066;
    font-weight:bold;
    cursor:pointer;
}
button:active{transform:scale(0.95);}

/* Proposal popup */
#proposal{
    position:fixed;
    top:50%; left:50%;
    transform:translate(-50%,-50%);
    background:rgba(0,0,0,0.9);
    padding:30px;
    border-radius:20px;
    display:none;
    text-align:center;
    z-index:10;
}
#proposal h2{color:#ff3399; margin-bottom:20px;}
#proposal button{margin:5px;}
</style>
</head>

<body>

<!-- Stars -->
<script>
for(let i=0;i<100;i++){
    let star=document.createElement('div');
    star.className='star';
    star.style.top=Math.random()*100+'%';
    star.style.left=Math.random()*100+'%';
    star.style.width=2+Math.random()*2+'px';
    star.style.height=2+Math.random()*2+'px';
    star.style.animationDuration=(Math.random()*3+1)+'s';
    document.body.appendChild(star);
}
</script>

<div class="container">
    <div class="heart">
        <div class="heart-text">Senior 💖</div>
    </div>

    <div class="typing">Happy Valentine's Day 💕</div>

    <button onclick="showProposal()">💌 Tap for Proposal 💍</button>
</div>

<!-- Proposal Modal -->
<div id="proposal">
    <h2>Will You Be Mine Forever? 💖</h2>
    <button onclick="proposalYes()">YES 💕</button>
    <button onclick="proposalNo()">NO 😜</button>
</div>

<script>
function showProposal(){
    document.getElementById('proposal').style.display='block';
}

function proposalYes(){
    document.getElementById('proposal').innerHTML="<h2>Yay! 💖💖 Happy Valentine's Day 🌹</h2>";
}

function proposalNo(){
    alert("Oh no! 😅 Try again ❤️");
}
</script>

</body>
</html>
