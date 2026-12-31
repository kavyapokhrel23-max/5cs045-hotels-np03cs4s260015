<?php require'connect.php';
	$hotelName = '';
	$price = 0;
	$city = 0;
	$error = '';

	if($_SERVER['REQUEST_METHOD']=="POST"){
		$hotelName = trim($_POST['hotelName'] ?? '');
		$price = (int) (trim($_POST['price'] ?? 0));
		$city = (int) (trim($_POST['cityid'] ?? 0));

		// checking if city id exists or not in the city tabel

		$stmt = $pdo->prepare("select * from exam_cities where city_id = ?");
		$stmt->execute([$city]);
		$row = $stmt->fetch(PDO::FETCH_ASSOC);

		if(!$row){
			die('please enter a valid city id');
		}
		if($hotelName==='' || strlen($hotelName)>100){
			$error = 'HotelName cannnot be empty and more than 100 characters';
		}
		elseif ($price<0) {
			$error = 'please set a price that is greater than 0';
		}

		elseif($city<0){
			$error = 'please enter a valid city id!';
		}

		else{
			try{
				$stmt = $pdo->prepare("insert into exam_hotels(hotel_name, price, city_id) values (?,?,?)");
				$stmt->execute([$hotelName, $price, $city]);
				header("location:index.php");
				exit;
			}
			catch(PDOException  $e){
				$error = $e;

			}
		}
	}


?>
<?php if($error): ?>
	<p><?php echo $error ?></p>
<?php endif; ?>
<link rel="stylesheet" href="style.css">
<form method="POST">
	
		<input type='text' placeholder = 'enter hotel name' name ='hotelName' required/>
		<input type='number' placeholder = 'enter price' name ='price' required/>
		<input type='number' placeholder = 'enter city id' name ='cityid' required/>
		<button type='submit'>add</button>
	
</form>