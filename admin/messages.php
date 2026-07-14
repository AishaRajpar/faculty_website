<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'Admin') {
    header("Location: ../login.php");
    exit();
}

// Mark as read when opened
if (isset($_GET['read'])) {
    $id = intval($_GET['read']);
    mysqli_query($conn, "UPDATE messages SET is_read = 1 WHERE message_id = $id");
    header("Location: messages.php");
    exit();
}

$res = mysqli_query($conn, "SELECT * FROM messages ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Messages</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">


    <style>
        body{ font-family: 'Inter', Arial, sans-serif; background:#f4f6f9; margin:0; }
        .container{ padding:20px; }
        h1{ color:#0A4F3F; font-family:'Fraunces', serif; margin-bottom:20px; }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            border-radius:10px;
            overflow:hidden;
        }

        th{ background:#0F6E56; color:white; padding:12px; }
        td{ padding:12px; text-align:left; border-bottom:1px solid #ddd; vertical-align:top; }
        tr.unread{ font-weight:bold; background:#eafaf3; }
        tr:hover{ background:#f1f1f1; }

        .delete{
            background:#e74c3c; color:white; padding:6px 10px;
            text-decoration:none; border-radius:6px;
        }

        .badge-new{
            background:#EF9F27; color:#000; padding:2px 8px;
            border-radius:10px; font-size:11px; margin-left:6px;
        }

        .logout{ background:blue; color:white; text-decoration:none; padding:6px 10px; border-radius:6px; }
        .back{ background:#7f8c8d; color:white; text-decoration:none; padding:6px 10px; border-radius:6px; }
        .no-data{ padding:15px; text-align:center; color:#777; }
    
        @media (max-width: 768px) {
            .container, .box { width: 94% !important; max-width: 94% !important; margin-left: auto !important; margin-right: auto !important; }
            table { display: block; overflow-x: auto; white-space: nowrap; }
            .top-bar { flex-direction: column; align-items: stretch !important; gap: 10px; }
            .top-bar form { flex-direction: column; }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Contact Messages</h1>

    <table>
    <tr>
        <th>From</th>
        <th>Subject</th>
        <th>Message</th>
        <th>Date</th>
        <th>Action</th>
    </tr>

    <?php if (mysqli_num_rows($res) === 0): ?>
        <tr><td colspan="5" class="no-data">No messages yet.</td></tr>
    <?php else: ?>
        <?php while($row = mysqli_fetch_assoc($res)) { ?>
        <tr class="<?= $row['is_read'] ? '' : 'unread' ?>">
            <td>
                <?= htmlspecialchars($row['name']) ?><br>
                <small><?= htmlspecialchars($row['email']) ?></small>
                <?php if (!$row['is_read']): ?><span class="badge-new">NEW</span><?php endif; ?>
            </td>
            <td><?= htmlspecialchars($row['subject'] ?: '—') ?></td>
            <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
            <td><?= date('d M Y, h:i A', strtotime($row['created_at'])) ?></td>
            <td>
                <?php if (!$row['is_read']): ?>
                    <a class="edit" href="messages.php?read=<?= $row['message_id'] ?>" style="background:#2980b9;color:white;padding:6px 10px;text-decoration:none;border-radius:6px;">Mark Read</a>
                <?php endif; ?>
                <a class="delete" href="delete_message.php?id=<?= $row['message_id'] ?>" onclick="return confirm('Delete this message?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    <?php endif; ?>

    </table>

    <br><br>
    <a class="back" href="dashboard.php">&larr; Dashboard</a>
    <a class="logout" href="../log.php">Logout</a>

</div>

</body>
</html>
