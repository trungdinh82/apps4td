 <script>
  $( function() {
    $( "#tabs" ).tabs({
      beforeLoad: function( event, ui ) {
        ui.jqXHR.fail(function() {
          ui.panel.html(
            "Couldn't load this tab. We'll try to fix this as soon as possible. " +
            "If this wouldn't be a demo." );
        });
      }
    });
    // hide touching
    $( "#touching" ).parent().hide();
  } );
  </script>
</head>
<body>
 
<div id="tabs">
  <ul>
    <li><a href="#tabs-1">Preloaded</a></li>
    <li><a href="waiter">Waiter</a></li>
    <li><a href="kitchen">Kitchen</a></li>
    <li><a href="cashier">cashier</a></li>
    <li><a href="manager">Manager</a></li>
  </ul>
  <div id="tabs-1">
    <p>This is a first tab</p>
  </div>
</div>