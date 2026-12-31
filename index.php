<?php require'connect.php';

  $stmt = $pdo->prepare('select * from exam_hotels join exam_cities on exam_hotels.city_id = exam_cities.city_id');
  $stmt->execute();
  $data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="A brief description of your page">
  <title>Document Title</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Hotels</h1>
  <a href='add.php'>add a hotel</a>
  <table border="1">
    <tr>
      <th>hotel_name</th>
      <th>price</th>
      <th>city_name</th>
    </tr>
    <?php foreach($data as $rows): ?>
      <tr>
        <td><?= htmlspecialchars($rows['hotel_name']) ?></td>
        <td><?= htmlspecialchars($rows['price']) ?></td>
        <td><?= htmlspecialchars($rows['city_name']) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
  
</body>
