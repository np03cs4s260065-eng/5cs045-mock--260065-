<?php 
require 'connect.php';
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     $field1 = trim($_POST['petName'] ?? '');
     $field2 = trim($_POST['species'] ?? '');
 
     $stmt = $pdo->prepare('INSERT INTO exam_pets (petName, species) VALUES (?, ?)');
     $stmt->execute([$petName, $species]);
 
     header('Location: index.php');
     exit;
 }
 ?>
 <p><a href="index.php">Back to list</a></p>
 <form action="add.php" method="post">
   <label for="petName">petName: </label>
   <input type="text" id="petName" name="petName"><br><br>
   <label for="species">species:</label>
   <input type="text" id="species" name="species"><br><br>
     <option value="option1">option1</option>
     <option value="option2">option2</option>
   </select>
   <br><br>
   <input type="submit" value="Submit">
 </form>
  ?>