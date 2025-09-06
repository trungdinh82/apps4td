
// replace all character from list at str string
const cleaning = (str, ...list)=>{
	str = str.toString()
	if(list.length < 1)
		list = ["`", "'", '"', ".", "!"]

	for( let i = 0;  i < list.length ; i++){
		str = str.replace( list[i], "" )
	}	
	return str
}		
