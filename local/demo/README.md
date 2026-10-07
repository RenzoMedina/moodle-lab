# Demo (`local_demo`)

Basico

- **Tipo:** Local
- **Frankenstyle:** `local_demo`
- **Autor:** Renzo Medina <medinast30@gmail.com>

## Instalación

Copia esta carpeta a:

```
moodle/local/demo/
```

Luego visita `admin/index.php` para completar la instalación, o vía CLI:

```bash
sudo -u www-data php admin/cli/upgrade.php --non-interactive
```

## Checklist antes de publicar

- [ ] Ajustar `$plugin->requires` en `version.php` según la versión real de Moodle destino.
- [ ] Revisar capacidades en `db/access.php`.
- [ ] Completar `classes/privacy/provider.php` si el plugin llega a guardar datos personales.
- [ ] Agregar `pix/icon.svg` (recomendado por Moodle para plugins modernos).
- [ ] Etiquetar versión semántica (`git tag vX.Y.Z`) antes de agregarlo como submódulo.
