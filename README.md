# Farbkönige & Domke GmbH – moderne Website

## Deployment auf STRATO
Den Inhalt dieses Ordners direkt in das Webroot des STRATO-Pakets hochladen. Es ist kein Node.js erforderlich.

Das Kontaktformular nutzt `api/anfrage.php`. Bitte nach Upload testen, ob `mail()` im gebuchten Paket freigeschaltet ist. Falls nicht, SMTP in der PHP-Datei ergänzen.

## GitHub Pages Preview
Alle HTML-, CSS- und JS-Pfade sind relativ und können daher auch in einem GitHub-Pages-Unterordner angezeigt werden. PHP funktioniert auf GitHub Pages nicht; das Formular zeigt dort bewusst einen Preview-Hinweis.

## Bildquellen / Lizenz
Die Preview nutzt kostenlose Bilder unter der Unsplash License. Vor dem finalen Go-Live ist lokales Hosting der Bilder empfohlen. Quellen:
- https://unsplash.com/photos/modern-living-room-with-neutral-tones-and-decor-j_S8cdk7yK8
- https://unsplash.com/photos/a-modern-living-room-with-neutral-tones-and-abstract-art-4IKsn-cgcck
- https://unsplash.com/photos/modern-living-room-with-minimalist-decor-and-neutral-tones-xVZYJePklnk
- https://unsplash.com/photos/modern-house-exterior-with-two-tall-windows-and-grey-siding-AkXPbYg_uvw
- https://unsplash.com/photos/building-under-renovation-with-scaffolding-protective-sheeting-and-a-worker-44HfmbH9NmY
- https://unsplash.com/photos/brown-parquet-floor-CVTmLMv5oG4

## Vor Livegang prüfen
- Geschäftsführer / USt-IdNr. im Impressum ergänzen.
- Echte Projektfotos statt Symbolbilder in Referenzen einsetzen.
- Google-Bewertungslink bzw. Widget eintragen.
- Partnerlogos nur nach Bestätigung einsetzen.

## SEO-Migration von der alten WordPress-Seite
`.htaccess` enthält 301-Weiterleitungen für die wichtigsten bisherigen URLs (Leistungen, Referenzen, Kontakt und Über-uns). Dadurch gehen bestehende Google-Signale nicht unnötig verloren.
