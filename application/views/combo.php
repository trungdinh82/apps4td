<style>

.showhand {
    cursor: pointer;
    cursor: hand;
}

.clear {
    clear: both;
}



#group_list span{
    font-weight:bolder;
    cursor: pointer;
    hand: pointer;
}
.bolder{
    font-weight:bold;
    color:red;
    text-decoration: underline;
}	

.frameClass{
    width: 100%;    
    height: 100%;
}

</style>
<div style="display:none">{table_name_list}</div>


<div class="mainPage" id="allTop" style="margin-top:10px;">
    <div class="cashier_link">
        <span class="pull-left">
            <div style="float:left">    
                <ul class="nav nav-tabs" style="text-align: right">
                    <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#"
                            style="color:#000000;font-weight: bolder;">
                            Tools
                            <span class="caret"></span>
                        </a>

                        <ul class="dropdown-menu">


                            <?php if($is_manager):?>
                            <li><a href="{site_url}main">Manager</a></li>
                            <?php endif;?>
                            <li><a href="{site_url}waiter">Refesh</a></li>
                            <!--li><a href="javascript:void(0)" id="trig">Testing Sound</a></li-->
                            <?php if($counting_turn):?>
                            <li><a href="javascript:void(0)" id="countTurn">Count Turn</li>
                            <?php endif; ?>

                            <li><a href="javascript:void(0)" class="showMorePrint">Instant Print</a></li>

                            <li><a href="javascript:void(0)" class="cleanOrder">Clean Order</a></li>

                            <li><a href="{site_url}login/logout">Log Out</a></li>
                        </ul>
                    </li>                
                </ul>
            </div>                
            <div style="float:left;font-size:1.8em;padding-left:30px;" id="group_list">
                <span id="server_tag" class="bolder" title="server_page">Server</span> &nbsp;&nbsp;&nbsp;
                <span id="cashier_tag" title="cashier_page">Cashier</span>
            </div>
        </span>
        <span class="pull-right">
            <div style="float:left;margin-right:320px;">
                <span class="more_tool">
                    <button class="btn-success" style="font-size:1.2em">Show More</button>
                </span>
                <span style="display:none" class="more_tool">

                    <?php if($timecheck):?>
                    <a href="{site_url}timecheck" class="btn btn-info">
                        Time Check
                    </a>
                    &nbsp;
                    <?php endif;?>

                    <?php if($submenu):?>

                    <a href="{site_url}" class="btn btn-info">
                        Other Design
                    </a>
                    &nbsp;
                    <?php endif;?>

                    <a href="{site_url}cashier" class="btn btn-info">Link to Cashier</a>

                    <button class="btn-success" style="font-size:1.3em">&nbsp;Hide&nbsp;</button>
                </span>


            </div>
            <div style="float:left">
                <span>
                    <img src="{assets}images/avatar.jpg"
                        style="border-radius:50px;width:35px;padding-bottom: 10px;padding-right: 5px; " />
                </span>
                <span style="font-weight: bolder;font-size: 1.3em;">
                    {waiter_name}
                </span>
                &nbsp;&nbsp;&nbsp;
                <a href="login" title="Log Out" alt="Log Out">
                    <span class="glyphicon glyphicon-log-out" style="font-size:1.5em"></span>
                </a>
            </div>
            <br clear="both" />
        </span>

    </div>
    <br class="clear" />
    <div style="font-weight: bolder;color:red;font-size:1.5em;font-style:italic;display: none;" id="alert_refesh">
        <div style="padding-top:10px;">Please Click
            <a href="{site_url}waiter" style="color:blue">here</a> to change to Dinner menu
        </div>
    </div>
</div>

<!-- MAIN PAGE -->
<div class="mainPage" style="padding:1px;" id="full_page">
    <div id="server_page">    
            <!-- <iframe src="{site_url}server" class="frameClass" scrolling="yes" frameBorder="0"></iframe>                      -->
    </div> 
    <div id="cashier_page" style="display:none">
            <!-- <iframe src="{site_url}cashier" class="frameClass" scrolling="yes" frameBorder="0"></iframe>                      -->
    </div>                         
</div>

<script>

$(function(){
    $("#server_page").load("server")
    $("#cashier_page").load("cashier")

    // setTimeout(() => {
    //    $("#server_page .mainPage").each(function(index, val){
    //         if(index==0)
    //             $(this).remove()
    //    }) 
    // }, 1000);

    $("#group_list span").on("click", function(){
        var checked = false
        
        if( $(this).index() == 0 ){
            // for server
            
            if(!$(this).hasClass("bolder")){
                checked = true
                $("#full_page div").toggle(1000)                
            }
        }else if( $(this).index() == 1 ){
            // for cashier
            
            if(!$(this).hasClass("bolder")){                
                checked = true
                $("#full_page div").toggle(1000)
            }
        }

    })
})

</script>