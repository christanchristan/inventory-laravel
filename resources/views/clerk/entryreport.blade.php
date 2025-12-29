@extends("clerk.master")
@section("content")
<hr>
<div id="chartContainer" style="height: 500px; width: 100%;"></div><br><br>
<script type="text/javascript">
	window.onload = function () {
	
	var chart = new CanvasJS.Chart("chartContainer", {
		theme: "light2", //"light1" "light2", "dark1", "dark2"
		animationEnabled: true, // change to true		
		title:{
			text: "በዚህ ወር የገቡ ዕቃዎች ሪፖርት  ሞዴል 19 ",
			fontSize: 20
		},
		toolTip:{
		shared: true,
		content: "{label} </br> ጠቅላላ ዋጋ (ETB): {y}"
	},
        axisY: {
		height:20,
		title: "የእቃዉ ጠቅላላ ዋጋ (ETB)",
		fontSize: 20,
		labelFontSize: 15
	},
	axisX: {
		title: "ዕቃዎች ስም ዝርዝር",
		fontSize: 20,
		labelFontSize: 13
	},
		data: [
		{
			// Change type to "bar", "area", "spline", "pie",etc.
			type: "column",
			yValueFormatString: "#,##0.\"\"",
            indexLable: "{label} ({y})",
			dataPoints: <?php echo json_encode($data, JSON_NUMERIC_CHECK);?>
		}]
	});
	chart.render();
	
	}
	</script>
@endsection