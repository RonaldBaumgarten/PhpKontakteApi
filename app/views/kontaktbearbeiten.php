<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Kontakt bearbeiten</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
	<h2>Kontakt bearbeiten</h2>
	<form method="POST" action="<?php echo $this->baseUrl . "aktualisieren"; ?>/<?php echo $this->kontakt->id; ?>">
        <div class="mb-3">
            <label for="vorname" class="form-label">Vorname:</label>
			<input type="text" class="form-control" id="vorname" name="vorname" value="<?php echo $this->kontakt->vorname ?>" required>
        </div>
        <div class="mb-3">
            <label for="nachname" class="form-label">Nachname:</label>
            <input type="text" class="form-control" id="nachname" name="nachname" value="<?php echo $this->kontakt->nachname ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">E-Mail:</label>
            <input type="email" class="form-control" id="email" name="email" value="<?php echo $this->kontakt->email ?>" required>
        </div>
        <div class="mb-3">
            <label for="telefon" class="form-label">Telefon:</label>
            <input type="text" class="form-control" id="telefon" name="telefon" value="<?php echo $this->kontakt->telefon ?>">
        </div>
        <button type="submit" class="btn btn-primary">Aktualisieren</button>
		<a href="<?php echo $this->baseUrl; ?>" class="btn btn-secondary">Abbrechen</a>
    </form>
</body>
</html>
