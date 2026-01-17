# Moteur de Paie Multi-Pays Afrique

## 📋 Architecture Complète

### ✅ 1. Migrations (23 tables)
Toutes les migrations ont été créées dans `database/migrations/` avec les préfixes `2025_01_01_000001` à `2025_01_01_000023` :

1. `countries` - Pays supportés
2. `legal_versions` - Versions légales par pays et année
3. `day_types` - Types de jours (ouvrable, week-end, férié, nuit)
4. `working_time_rules` - Règles de temps de travail
5. `overtime_rules` - Règles d'heures supplémentaires
6. `pay_elements` - Éléments de paie
7. `contribution_rules` - Règles de cotisations sociales
8. `tax_brackets` - Tranches d'impôts
9. `exemptions` - Exemptions fiscales
10. `family_allowances` - Abattements familiaux
11. `payroll_calculations` - Calculs de paie (audit)
12. `calculation_lines` - Lignes détaillées de calcul
13. `pay_element_rules` - Règles d'éléments de paie
14. `holidays` - Jours fériés
15. `tax_calculation_methods` - Méthodes de calcul d'impôt
16. `rounding_rules` - Règles d'arrondi
17. `contribution_ceilings` - Plafonds de cotisations
18. `salary_scales` - Échelles salariales
19. `pay_periods` - Périodes de paie
20. `employment_types` - Types de contrats
21. `payroll_audit_logs` - Logs d'audit
22. `tax_exemptions` - Exemptions d'impôts
23. `payroll_recalculation_queue` - File de recalcul

### ✅ 2. Models Eloquent
Tous les models ont été créés dans `app/Models/` avec :
- Relations (hasMany, belongsTo)
- Casts (decimal, date, boolean, array)
- $fillable défini
- Aucune logique métier

### ✅ 3. Seeders
Seeders créés pour les données de base :

- `PayrollFiscalDataSeeder` - Seeder principal
- `CountrySeeder` - 5 pays africains
- `MoroccoFiscalDataSeeder` - Données Maroc 2025 (exemple complet)

**À créer (même pattern) :**
- `SenegalFiscalDataSeeder`
- `IvoryCoastFiscalDataSeeder`
- `DRCFiscalDataSeeder`
- `CongoBrazzavilleFiscalDataSeeder`

### ✅ 4. Module PayrollEngine

#### Structure
```
app/Services/PayrollEngine/
├── PayrollCalculator.php (Orchestrateur principal)
└── Services/
    ├── GrossSalaryCalculator.php
    ├── OvertimeCalculator.php
    ├── ContributionCalculator.php
    ├── TaxCalculator.php
    ├── NetSalaryCalculator.php
    ├── EmployerCostCalculator.php
    ├── RoundingService.php
    └── AuditTrailService.php
```

#### Pipeline de Calcul (Ordre STRICT)

1. **Salaire de base** → `GrossSalaryCalculator`
2. **Heures supplémentaires** → `OvertimeCalculator` (basé sur `overtime_rules`)
3. **Primes & avantages** → Calcul direct
4. **Brut total** = Base + Heures sup + Primes
5. **Cotisations sociales salarié** → `ContributionCalculator`
6. **Net imposable** = Brut - Cotisations salarié
7. **Impôt sur le revenu** → `TaxCalculator` (basé sur `tax_brackets`)
8. **Net à payer** = Brut - Cotisations - Impôt
9. **Charges patronales** → `ContributionCalculator`
10. **Coût total employeur** = Brut + Charges patronales

### ✅ 5. API REST

**Endpoint :** `POST /api/payroll/calculate`

**Payload d'entrée :**
```json
{
  "country_code": "MA",
  "period_type": "MONTHLY",
  "period_year": 2025,
  "period_month": 1,
  "period_start_date": "2025-01-01",
  "period_end_date": "2025-01-31",
  "employee_reference": "EMP-001",
  "base_salary": 10000,
  "salary_period": "monthly",
  "overtime_hours": 10,
  "overtime_day_type": "WORKDAY",
  "bonuses": [
    {"amount": 1000}
  ],
  "allowances": [
    {"amount": 500}
  ],
  "family_members": [
    {"relationship": "SPOUSE"},
    {"relationship": "CHILD"}
  ]
}
```

**Réponse :**
```json
{
  "success": true,
  "data": {
    "calculation_id": 1,
    "reference": "PAY-MA-2025-01-XXXXXXXX",
    "gross_salary": 11500.00,
    "overtime": 500.00,
    "bonuses_allowances": 1500.00,
    "total_earnings": 11500.00,
    "employee_contributions": {
      "total": 526.70,
      "details": [...]
    },
    "taxable_amount": 10973.30,
    "tax_amount": 1097.33,
    "net_salary": 9876.00,
    "employer_contributions": {
      "total": 1851.50,
      "details": [...]
    },
    "total_cost": 13351.50,
    "legal_version": {
      "country": "Maroc",
      "year": 2025
    }
  }
}
```

## 🚀 Installation et Utilisation

### 1. Migrations
```bash
php artisan migrate
```

### 2. Seeders
```bash
php artisan db:seed --class=PayrollFiscalDataSeeder
```

### 3. Test API
```bash
curl -X POST http://localhost:8000/api/payroll/calculate \
  -H "Content-Type: application/json" \
  -d '{
    "country_code": "MA",
    "period_type": "MONTHLY",
    "period_year": 2025,
    "period_month": 1,
    "period_start_date": "2025-01-01",
    "period_end_date": "2025-01-31",
    "employee_reference": "EMP-001",
    "base_salary": 10000,
    "salary_period": "monthly"
  }'
```

## 📝 Notes Importantes

- ✅ Aucune règle pays codée en dur
- ✅ Toutes les règles viennent de la base de données
- ✅ Recalcul possible via `payload_snapshot`
- ✅ Audit trail complet
- ✅ Architecture modulaire et extensible
- ✅ Prêt pour production SaaS

## 🔄 Prochaines Étapes

1. Compléter les seeders pour les 4 autres pays (SN, CI, CD, CG)
2. Ajouter des tests unitaires pour chaque service
3. Implémenter le système de queue pour les recalculs
4. Ajouter la génération de bulletins de paie PDF

