<?php 
require 'connect.php';
 ?>
 <p><a href="add.php">Add Record</a></p>
 <?php
 try {
   $sql = "SELECT petID, petName,species FROM exam_pets";
   $result = $pdo->query($sql);
   if ($result->rowCount() > 0) {
     echo "<table><tr><th>petID</th><th>petName</th><th>species</th><th>Actions</th></tr>";
     while ($row = $result->fetch()) {
       echo "<tr>";
       echo "<td>" . htmlspecialchars($row['petID']) . "</td>";
       echo "<td>" . htmlspecialchars($row['petName']) . "</td>";
       echo "<td>" . htmlspecialchars($row['species']) . "</td>";
       echo "<td><a href=\"edit.php?id=" . (int) $row['id'] . "\">Edit</a> ";
       echo "<a href=\"delete.php?id=" . (int) $row['id'] . "\">Delete</a></td>";
       echo "</tr>";
     }
     echo "</table>";
     unset($result);
   } else {
     echo "No records found.";
   }
 } catch (PDOException $e) {
   echo "Error: " . $e->getMessage();
 }
  ?>