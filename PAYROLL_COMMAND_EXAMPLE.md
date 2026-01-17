# Commande de Calcul de Paie - Exemples d'utilisation

## Commande de base

```bash
php artisan payroll:calculate
```

## Exemple complet pour le cas demandé

```bash
php artisan payroll:calculate \
  --country=MA \
  --base-salary=8000 \
  --status=cadre \
  --contract=CDI \
  --normal-hours=160 \
  --overtime-25=10 \
  --overtime-50=5 \
  --night-hours=8 \
  --holidays=2 \
  --transport=300 \
  --bonus=500 \
  --advance=400 \
  --year=2025 \
  --month=1
```

## Exemples par pays

### Maroc (MA)
```bash
php artisan payroll:calculate --country=MA --base-salary=8000 --year=2025
```

### Sénégal (SN)
```bash
php artisan payroll:calculate --country=SN --base-salary=200000 --year=2025
```

### Côte d'Ivoire (CI)
```bash
php artisan payroll:calculate --country=CI --base-salary=150000 --year=2025
```

### RDC (CD)
```bash
php artisan payroll:calculate --country=CD --base-salary=5000000 --year=2025
```

### Congo-Brazzaville (CG)
```bash
php artisan payroll:calculate --country=CG --base-salary=200000 --year=2025
```

## Paramètres disponibles

| Option | Description | Exemple |
|--------|-------------|---------|
| `--country` | Code pays (MA, SN, CI, CD, CG) | `--country=MA` |
| `--base-salary` | Salaire de base mensuel | `--base-salary=8000` |
| `--status` | Statut (cadre, non-cadre) | `--status=cadre` |
| `--contract` | Type de contrat (CDI, CDD, etc.) | `--contract=CDI` |
| `--normal-hours` | Heures normales par mois | `--normal-hours=160` |
| `--overtime-25` | Heures supplémentaires à 25% | `--overtime-25=10` |
| `--overtime-50` | Heures supplémentaires à 50% | `--overtime-50=5` |
| `--night-hours` | Heures de nuit | `--night-hours=8` |
| `--holidays` | Jours de congés pris | `--holidays=2` |
| `--transport` | Avantage transport (montant) | `--transport=300` |
| `--bonus` | Prime/rendement (montant) | `--bonus=500` |
| `--advance` | Avance sur salaire | `--advance=400` |
| `--year` | Année fiscale | `--year=2025` |
| `--month` | Mois (1-12) | `--month=1` |

## Mode interactif

Si vous lancez la commande sans paramètres, elle vous demandera les informations manquantes :

```bash
php artisan payroll:calculate --country=MA
```

## Résultats affichés

La commande affiche :
- ✅ Rémunération (brut, heures sup, primes)
- 📉 Déductions (cotisations salarié, impôt)
- 💵 Salaire Net à Payer
- 🏢 Coût Employeur (CTC)
- 📊 Détail des charges patronales
- 📋 Informations (référence, taux, etc.)

