# Exemple de Calcul de Paie - Cas Réel

## Commande pour le cas demandé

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

## Paramètres utilisés

- **Pays** : Maroc (MA)
- **Salaire de base mensuel** : 8 000 MAD
- **Statut** : Salarié cadre
- **Contrat** : CDI, temps plein
- **Heures normales** : 160 h/mois
- **Heures supplémentaires** : 10 h à 25% + 5 h à 50%
- **Heures de nuit** : 8 h
- **Congés pris** : 2 jours payés
- **Avantages** : Transport 300 MAD, Prime rendement 500 MAD
- **Retenues** : Avance sur salaire 400 MAD
- **Législation** : 2025 (ou 2026 si les seeders sont mis à jour)

## Calcul attendu (Maroc 2025)

### Rémunération
- Salaire de base : 8 000 MAD
- Heures sup 25% : ~78 MAD (10h × taux horaire × 1.25)
- Heures sup 50% : ~96 MAD (5h × taux horaire × 1.50)
- Heures de nuit : ~62 MAD (8h × taux horaire × 1.25)
- Total heures sup : ~236 MAD
- Avantages : 800 MAD (300 transport + 500 prime)
- **Total Brut : ~9 036 MAD**

### Déductions
- CNSS Employé (4.58%) : ~414 MAD (sur plafond 6000)
- Impôt sur le revenu : Selon tranches (10% à partir de 30 001 MAD)
- Avance : 400 MAD
- **Total Déductions : ~814 MAD + Impôt**

### Résultat
- **Salaire Net : ~8 222 MAD - Impôt - 400 avance**
- **Coût Employeur : ~9 036 + Charges patronales CNSS (16.10%)**

## Notes importantes

⚠️ **Législation 2026** : Les seeders créés sont pour 2025. Pour 2026, il faudra :
1. Créer de nouvelles versions légales avec `year = 2026`
2. Mettre à jour les règles fiscales si elles ont changé
3. Utiliser `--year=2026` dans la commande

## Alternative : Mode interactif

Si vous voulez être guidé étape par étape :

```bash
php artisan payroll:calculate --country=MA
```

La commande vous demandera ensuite chaque paramètre manquant.

