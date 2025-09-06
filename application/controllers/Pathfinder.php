<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pathfinder extends CI_Controller {
	 
	public function index($param = "")
	{
		// create categories for menu	
		echo $param;
		switch($param):
			case 'xml':
				echo '<!DOCTYPE glossary PUBLIC "-//OASIS//DTD DocBook V3.1//EN">
 <glossary><title>example glossary</title>
  <GlossDiv><title>S</title>
   <GlossList>
    <GlossEntry ID="SGML" SortAs="SGML">
     <GlossTerm>Standard Generalized Markup Language</GlossTerm>
     <Acronym>SGML</Acronym>
     <Abbrev>ISO 8879:1986</Abbrev>
     <GlossDef>
      <para>A meta-markup language, used to create markup
languages such as DocBook.</para>
      <GlossSeeAlso OtherTerm="GML">
      <GlossSeeAlso OtherTerm="XML">
     </GlossDef>
     <GlossSee OtherTerm="markup">
    </GlossEntry>
   </GlossList>
  </GlossDiv>
 </glossary>';
 				break;
 			case 'json':
 					echo '{"menu": {
  "id": "file",
  "value": "File",
  "popup": {
    "menuitem": [
      {"value": "New", "onclick": "CreateNewDoc()"},
      {"value": "Open", "onclick": "OpenDoc()"},
      {"value": "Close", "onclick": "CloseDoc()"}
    ]
  }
}}';
 				break;
 			
 			case 'npb':
 				echo "29.586139, -98.620089";
 				break;
 				
 			case 'jpl':
 				echo "29.584521, -98.618151";
 				break;	
 			default:
 					echo "<h1>Welcome to Path Finder Webservice</h1>";
 				break;	
		endswitch;
		echo "\n\n";
	}
}
