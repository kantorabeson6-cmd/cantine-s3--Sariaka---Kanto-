# Journal IA : ETU<4708>

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : RABEMAROKOTO Rabeson Kanto 
- **Numéro d'étudiant** : ETU 4708

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 |18/12/26|ChatGPT |Pourrait tu me donner les etapes pour realiser T1 et T2 |Pour T1, j’ai créé la route POST /reserver dans public/index.php afin de récupérer les données du formulaire, les enregistrer dans la base SQLite avec un montant de 0 Ar et afficher un message de confirmation. | |ccc6a88 |
| 2 | | | | | | |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : Dans public/index.php
```php
if ($erreur === null) {
    if ($fin < $debut) {
        $erreur = "R2 : La date de fin ne peut pas être avant la date de début.";
    }
}
```
Ce code montre que si la date de fin est inferieur a la date de debut alors on affiche le message $erreur 