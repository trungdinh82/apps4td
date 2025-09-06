<style>
#circle {
      width: 600px;
      height: 600px;
      -webkit-border-radius: 25px;
      -moz-border-radius: 25px;
      border-radius: 400px;
      background: red;
    }

 </style>
   
<div id="circle" style="margin-top:200px;margin-left:500px;" onclick="getNum()">
    <div style="font-size:20em;padding-left:150px;padding-top:100px;color:white" id="numberH">
        20
    </div>
</div>

<script>
  var list = []

  function getNum() {
    
    let number = 0;

    do {
       number = getRandomInt(99);
       if( !list.includes(number) ){
          list.push(number);
          break;
       }
    }while( 1==1 )

    $("#numberH").html( number )
  }
  
  function getRandomInt(max) {
    return Math.floor(Math.random() * max + 1);
  }

  document.onkeydown = function(e){
    getNum()
  }


  

</script>