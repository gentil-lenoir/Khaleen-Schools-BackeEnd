| Section              | Description                                                            | Type           |
| -------------------- | ---------------------------------------------------------------------- | -------------- |
| 🏠 Tableau de bord   | Vue globale (statistiques, alertes, résumé de la journée)              | Vue principale |
| 👨‍🏫 Enseignants    | Liste + suivi de présence, performance, rapports                       | Module CRUD    |
| 🧑‍🎓 Élèves         | Liste, fiches, comportements, sanctions, progression                   | Module CRUD    |
| 📘 Cours / Horaires  | Emplois du temps, suivi des cours, conflits d’horaires                 | Planification  |
| 🧾 Notes & Bulletins | Validation des notes, calcul des moyennes, génération de bulletins PDF | Système        |
| 📊 Statistiques      | Graphiques des performances (par classe, matière, enseignant)          | Analytique     |
| 📈 Analyses          | Données plus poussées (prévisions, détection anomalies, taux réussite) | Analytique IA  |
| 💬 Communication     | Notifications, annonces internes, suivi des messages enseignants       | Communication  |
| ⚙️ Paramètres        | Année scolaire, matières, configuration du système académique          | Administration |


types d autorisation
| Type d’autorisation             | Description                                                 | Origine        |
| ------------------------------- | ----------------------------------------------------------- | -------------- |
| ✏️ Modification de notes        | Quand un enseignant veut changer une note déjà validée      | Enseignant     |
| 📚 Ajout / suppression de cours | Lorsqu’un enseignant souhaite créer ou annuler un cours     | Enseignant     |
| 🧾 Rapport de retard            | Justification d’un retard ou absence                        | Enseignant     |
| 🧑‍🎓 Changement de classe      | Demande de transfert d’un élève                             | Secrétariat    |
| 🕒 Changement d’horaire         | Modification d’emploi du temps                              | Enseignant     |
| 📤 Communication externe        | Envoi d’un message public aux parents                       | Administration |
| 🪪 Accès restreint              | Demande d’accès à certaines données (notes, rapports, etc.) | Tout personnel |
