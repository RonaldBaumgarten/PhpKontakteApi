<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Alle Kontakte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Kontaktliste</h2>
        <a href="hinzufuegenseite/" class="btn btn-success">+ Neuer Kontakt</a>
    </div>

    <table class="table table-bordered table-striped align-middle text-center">
        <thead class="table-dark">
            <tr>
                <th>Vorname</th>
                <th>Nachname</th>
                <th>Email</th>
                <th>Telefon</th>
                <th>Aktionen</th>
            </tr>
        </thead>
        <tbody>
			<?php

			if($info->rowCount()>0) {
				while($kontakt = $info->fetch(PDO::FETCH_ASSOC)){

			?>
            <tr>
				<td><?php echo $kontakt['vorname']; ?></td>
				<td><?php echo $kontakt['nachname']; ?></td>
				<td><?php echo $kontakt['email']; ?></td>
				<td><?php echo $kontakt['telefon']; ?></td>
                <td>
				<a href="bearbeiten/<?php echo $kontakt['id']; ?>" class="btn btn-primary btn-sm me-1">
                        ✏️ Bearbeiten
                    </a>
                    <a href="loeschen/<?php echo $kontakt['id']; ?>" class="btn btn-danger btn-sm">
                        🗑️ Löschen
                    </a>
                </td>
			</tr>
			<?php
				}
			}else{
				echo "Keine Datei!";
			}

			?>
        </tbody>
    </table>
</body>
</html>
