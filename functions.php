<?php
function h($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function getCreatorById(PDO $pdo, int $id): ?array
{
    $sql = "SELECT id, name FROM creators WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->bindValue(":id", $id, PDO::PARAM_INT);

    $stmt->execute();

    $creator = $stmt->fetch(PDO::FETCH_ASSOC);

    return $creator ?: null;
}