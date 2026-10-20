Title:
Projekt: Einmalige Link-Erstellung für sichere Datenübertragung Ziel: Entwicklung eines Systems zur Erzeugung von einmaligen Links für die sichere Übermittlung von Passwörtern und Zugangsdaten in der Laravel-Anwendung Rocks. Aufgaben:


1. 
Einmalige Links erzeugen: Entwickele eine Funktion, die einmalige Links erzeugt, in die Texte (wie Passwörter oder Zugangsdaten) eingefügt werden können. Diese Links sollten in der Lage sein, an Kunden weitergeleitet zu werden.

2. 
Link-Verfolgung: Implementiere eine Tracking-Funktion, die erfasst, wenn ein Kunde auf den Link klickt. Nach dem Klick sollte der Text aus der Datenbank gelöscht werden.
- check if used up
- protect against two opens at the same time
-- so set the viewed_at as soon as it is opened
--- and only show when viewed_at is null

3. 
Link-Verfallszeit: Stelle sicher, dass der Link nach einer bestimmten Anzahl von Stunden (X Stunden) abläuft. Nach Ablauf dieser Zeit sollte der Link und der zugehörige Text automatisch aus der Datenbank gelöscht werden.
- set expiry date
-- add in migration
-- put input in create page
-- put exact time when it will be deleted in show page
-- set up a way to check and eventually delete it what is the smartest way to do that
-- the smartest way to do that is a laravel schedule
- check for expiry date

4. 
Sicherheitsmaßnahmen: Implementiere Sicherheitsmaßnahmen, um sicherzustellen, dass niemand den Link durch Weiterleitung erneut öffnen kann. Überlege, ob ein Zwei-Wege-Authentifizierungssystem mit Passwort implementiert werden könnte, um die Sicherheit zu erhöhen.
- have password associated with each link
-- if password is set then match ask for password before seeing it
-- send password in form through POST and match in controller
--- make migration
--- add password field as string? and nullable
--- add password input in front end
--- add casting password to hashed in model Link
--- look into storing passwords again with hashing and all

--- add helper function in mode Link of requiresPassword: $this->password !== null
--- in RevealController see if (requiresPassword) show form with input for password
--- send form via post
--- if password match return secret
--- else back to show

Bitte beachte, dass alle entwickelten Funktionen den Datenschutzbestimmungen entsprechen und die Sicherheit der Kundendaten gewährleisten müssen. Viel Erfolg bei der Umsetzung dieses Projekts!
- throttling
- dont cache secret
- no referer

- fehlerseiten schöner machen
- migartions down Änderungen rückgängig machen