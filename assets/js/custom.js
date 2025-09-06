(function($) { 
// This variable is available only inside this plugin 
	
	$.fn.bigsize = function(options) { 
		// Plugin options default values 
		var settings = $.extend({ 
							class: "active", 
							id: "td_container",
							onTextAdd: function() {} 
						}, options );
						
		return this.each( function() { 
			$(this).attr("class", settings.class); 
			$(this).attr("id", settings.id);
			// Callback function is called at this point 
			settings.onTextAdd.call();		
		}); 
	}; 
	
	window.td_saveData = function(name, value){
		$('body').data(name, value);
	};
	
	window.td_getData = function(name){
		return $('body').data(name);
	};
	
	
	//validate input
	window.validateTable = function(element){
		
		// for input
		return $(element+' input').each(function(){
					if($(this).hasClass('td_number')){
						td_saveData('order', '');
						// number only
						$(this).keyup(function(){
							$value = parseInt($(this).val());
							
							if( Number.isInteger($value) ){
								td_saveData('order', $value);
							}else {
								td_saveData('order', '');
							}
								
							$(this).val(td_getData('order'));
			
						});
					}else if($(this).hasClass('td_price')){
								td_saveData('price', '');
								// float only
								$(this).keyup(function(){
									$value = ($(this).val());
									if( !isNaN($value) ){
										td_saveData('price', $value);
									}
									$(this).val(td_getData('price'));
								});
							}
		});
		
	};
	
}(jQuery));