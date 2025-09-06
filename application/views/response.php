<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.4/angular.min.js"></script>

<div ng-app="myApp" ng-controller="myCtrl">	
	
<form ng-submit="sendPost()">

	<div>
		<style>
			.contact_width{width:800px;margin-bottom:10px;}
		</style>
	
		<div style="padding-left:5px;">
			
			<div>
				<div class="row contact_width">
					<div class="col-md-12 bg-primary" ng-repeat="row in contentTable" style="font-size:1.4em;">
						<div ng-if="row.ACT == 'server' ">
							<b style="color:yellow" >(F)</b>: {{row.CONTENT}}</div>
						<div ng-if="row.ACT != 'server' " align="right">
							<b style="color:red" >(A)</b> {{row.CONTENT}}</div>	
					</div>
					<div style="padding-top:20px;">
						<input type="text" style="height:50px; font-size:2em;width:655px;" required  ng-model="texting" placeholder="Enter you message" />
						<button type="submit" class="btn btn-primary" style="height:50px; width:140px;margin-bottom:14px;font-size:1.5em;">Send</button>
					</div>
					
				</div>
				<div style="padding-top:2px;">
					
				</div>
			</div>
		</div>
	</div>	
</form></div>

<script>
	// angularjs
	
	var app = angular.module("myApp", []);
	app.controller("myCtrl", function($scope, $http, $interval) {
		var tableList = [];
		$scope.result = 0;
		
	// load chatting
		var stop = $interval(function() {
			
			$http.get( "{site_url}/response/loadchatting") .then(
				function(response){	// success
					console.log(response);
					$scope.contentTable = response.data;
				}
			);
			
		}, 2000);
		
		$scope.sendPost = function () {
			//$interval.cancel(stop);
			
			$scope.contentTable = [];
			
			var data = $.param({
                fContent: $scope.texting,
				fAct: 'admin'
            });
        
            var config = {
                headers : {
                    'Content-Type': 'application/x-www-form-urlencoded;charset=utf-8;'
                }
            }
			
		// add chatting
			$http.post( "{site_url}/response/addChatting", data, config ) .then(
				function(response){	// success
					//tableList.push({act:'server', text: $scope.texting});
					
					//$scope.contentTable = tableList;
					
					$scope.result = response.data;
					$scope.texting = '';
			}, function(response){	// fail
					//$scope.result = 456;
			});
			
						
		};
	});
</script>	
