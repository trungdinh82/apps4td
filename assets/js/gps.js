function distance(lat1, lon1, lat2, lon2, unit) {
    if ((lat1 == lat2) && (lon1 == lon2)) {
        return 0;
    }
    else {
        var radlat1 = Math.PI * lat1/180;
        var radlat2 = Math.PI * lat2/180;
        var theta = lon1-lon2;
        var radtheta = Math.PI * theta/180;
        var dist = Math.sin(radlat1) * Math.sin(radlat2) + Math.cos(radlat1) * Math.cos(radlat2) * Math.cos(radtheta);
        if (dist > 1) {
            dist = 1;
        }
        dist = Math.acos(dist);
        dist = dist * 180/Math.PI;
        dist = dist * 60 * 1.1515;
        if (unit=="K") { dist = dist * 1.609344 }
        if (unit=="N") { dist = dist * 0.8684 }
        return dist;
    }
}

window.updateLocation = function(position){
    var lat = position.coords.latitude;
    var lon = position.coords.longitude;
    var accuracy = position.coords.accuracy;
    
    //alert(lat + "  "+lon + "  "+ accuracy)
    
    //lat1 = 29.5184029;
    //lon1 = -98.50620359999999 ;
    
    //lat1 = 29.5816021;  
    //lon1 = -98.618262;			
    
    lat1 = 29.5815593  
    lon1 = -98.6182118
    //lon1= -98.6182676
    
    // HC building
    lat1 = 29.5844435  
    lon1 = -98.6191918
    
    //lat2 = 29.581612500000002
    //lon2 = -98.6182551
    
    lat2 = 29.581610899999998  
    lon2 = -98.61824639999999 //0.0017986805867463694
    
    //HC building
    lat2 = 29.5844435  
    lon2 = -98.6191918
    
    k = distance(lat1, lon1, lat2, lon2, "K");
    //alert(k)
    k = distance(lat1, lon1, lat2, lon2, "N");
    //alert(k)
    
    
    var R = 6371000; // metres
    
    var φ1 = lat1//.toRadians();
    var φ2 = lat2//.toRadians();
    var Δφ = (lat2-lat1)//.toRadians();
    var Δλ = (lon2-lon1)//.toRadians();

    var a = Math.sin(Δφ/2) * Math.sin(Δφ/2) +
            Math.cos(φ1) * Math.cos(φ2) *
            Math.sin(Δλ/2) * Math.sin(Δλ/2);
    var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));

    var d = R * c;
    
    /*
    dlon = lon2 - lon1 
    dlat = lat2 - lat1 
    a = (Math.sin(dlat/2))^2 + Math.cos(lat1) * Math.cos(lat2) * (Math.sin(dlon/2))^2 
    c = 2 * Math.atan2( Math.sqrt(a), Math.sqrt(1-a) ) 
    d = R * c;// (where R is the radius of the Earth)
    */
    //alert(d)
};

/*
window.handleLocationError = function(error){
    switch(error.code){
        case 0:
            // unknown error
            break;
        
        case 1:
            // user denied permission
            break;
            
        case 2:
            // location technique failed
            break;
            
        case 3:
            // timeout reached
            break;
    };	
};


window.loadGeo = function(){
    if(navigator.geolocation){
        //alert("support");
        
        // create watch
        var watchedId = navigator.geolocation.watchPosition(updateLocation, handleLocationError);
        
        //
        navigator.geolocation.getCurrentPosition(updateLocation, handleLocationError, {timeout: 5000});
        // process location update3
        
        // cancel update
        navigator.geolocation.clearWatch(watchedId);
        
    }else{
        alert("no support");
    }
};

window.addEventListener("load", loadGeo, true);
*/

array_check = "array_check"

function setSession(variable_val, new_val){
    sessionStorage.setItem( variable_val, new_val )
}

function getSession(variable_val){
    return sessionStorage.getItem( variable_val )
}