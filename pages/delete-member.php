<?php
// pages/delete-member.php

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?page=members");
    exit;
}

$memberId = (int) $_GET['id'];

try {
    // Delete query execute karein
    $stmt = $pdo->prepare("DELETE FROM members WHERE id = ?");
    $stmt->execute([$memberId]);
    
    // Delete hone ke baad wapas members list par bhejein ek success message ke sath
    header("Location: index.php?page=members&msg=deleted");
    exit;

} catch (\PDOException $e) {
    echo "<div style='padding: 20px; color: red;'>Error deleting member: " . $e->getMessage() . "</div>";
    echo "<a href='index.php?page=members' class='club-btn'>Go Back</a>";
}
?>