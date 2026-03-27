<style>
    <?php if ($regular_kitchen): ?>@import url("{assets}css/functions/kitchen_regular.css");

    <?php endif ?>
</style>

<style>
    tr {
        cursor: hand;
        cursor: pointer;
    }

    .temp_but {
        margin-bottom: 5px;
    }

    .frame_border {
        border: 4px solid black;
        border-radius: 15px;
        border-style: double
    }
</style>

<audio id="player" controls="controls" autoplay="autoplay" hidden>
    <source id="mp3_src" src="" type="audio/mp3" />
</audio>

<span class="pull-left" style="font-weight: bolder;">
    <span>
        <input type="checkbox" style="width:25px;height:25px;" id="togoDrink">
        <label style="font-size:1.4em;" for="togoDrink">Show Togo Drink</label>
    </span>
    &nbsp;&nbsp;&nbsp;&nbsp;
    <span>
        <input type="checkbox" style="width:25px;height:25px;" id="no_speech">
        <label style="font-size:1.4em;" for="no_speech">No Speech</label>
    </span>
</span>

<span class="pull-right">
    <?php echo ($regular_kitchen) ? '<a href="{site_url}kitchen/index/old">Old Design</a>' : '<a href="{site_url}kitchen">New Design</a>' ?>
    &nbsp;&nbsp;

    <a href="javascript:stop_alert()" class="no_sound"><img src="{assets}images/nosound.jpg" style="width:60px;" /></a>
    &nbsp;&nbsp;

    <a href="javascript:void(0)" class="turnOnAlert">
        <img src="{assets}images/soundOff.png" style="height:60px;" />
    </a>

    <a href="javascript:void(0)" class="turnOffAlert">
        <img src="{assets}images/soundOn.png" style="height:60px;" />
    </a>

    &nbsp;&nbsp;
    <button id="autoSound" style="font-size:1.8em;background-color:white;font-weight:bolder;height:60px;">Auto Sound is <b style='color:blue'>OFF</b></button>

    <a href="{site_url}kitchen" class="btn btn-success" role="button">Refesh</a>
    <?php if ($is_manager): ?>
        &nbsp;&nbsp;
        <a href="{site_url}main" class="btn btn-warning" role="button">Manager</a>
        &nbsp;&nbsp;
    <?php endif; ?>
    <!--button type="button" class="btn btn-primary" id="trig" >Testing Sound</button-->

    <a href="{site_url}login/logout" class="btn btn-success" role="button">Log Out</a>
</span>
<br clear="both" />
<div style="height:10px;"></div>

<!-- <div id="loading_page" style="float:left;width:83%;"></div> -->
<div id="loading_page" style="<?php echo ($regular_kitchen) ? '' : 'float:left' ?>;width:83%;"></div>
<div style="float:right;width:15%;border-style: dotted;border-radius: 15px;" align="center" id="bin_area">
    <h3>
        <font style="color:red;">Done Order</font>
    </h3>
    <div style="margin-bottom:10px;">( Click an order in this box to review it on left side )</div>
    <div id="table_done_list"></div>
</div>

<br clear="both" />
<!---------------------------End of Kitchen Page------------------------>

<script>
    site_url = "{site_url}";
    assets = "{assets}";
    subdomain = "{subdomain}";

    getTableBack = false;

    window.regular_data = {
        "regular_kitchen": <?php echo ($regular_kitchen) ? 'true' : 'false' ?>
    }

    const speech_list = `{speech_list}`

    $(function() {
        $.getScript(assets + "js/functions/kitchen_js.js", function(data, textStatus, jqxhr) {
            // success		
        });
    });

    window.open = function(verb, url, data, target) {
        var form = document.createElement("form");
        form.action = url;
        form.method = verb;
        form.target = target || "_self";
        if (data) {

            for (var key in data) {
                var input = document.createElement("textarea");
                input.name = key;
                input.value = typeof data[key] === "object" ? JSON.stringify(data[key]) : data[key];
                form.appendChild(input);
            }
        }
        form.style.display = 'none';
        document.body.appendChild(form);
        form.submit();
    };
</script>