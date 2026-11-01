# Spécifications fonctionnelles — Marketplace alimentaire "fait maison / artisanat"

**Version :** 1.0
**Statut :** Étude de faisabilité / cahier des charges
**Périmètre :** France uniquement

---

## 1. Résumé exécutif & objectifs

### 1.1 Concept

Plateforme web (responsive, **non mobile-first**) permettant à des tiers de **vendre des pâtisseries "fait maison / artisanat"** en ligne, sur le modèle général d'une marketplace de mise en relation.

### 1.2 Mode de mise en relation

**Pas de livraison gérée par la plateforme.** Le client se déplace et **retire la commande sur place** chez le vendeur (rencontre directe). La plateforme assure la mise en relation, la réservation et le paiement en ligne le cas échéant.

### 1.2 Modèle économique

Deux abonnements complémentaires, facturés via Stripe Billing :

| Abonnement | Objet | Tarification |
|---|---|---|
| **Abonnement A — Mise en vente** | Droit de publier des annonces sur la plateforme | Forfait unique (défini plus tard) |
| **Abonnement B — Paiement Stripe** | Activer le paiement en ligne pour ses ventes | **Fixe** (abonnement de base) + **variable** (commission qui s'applique à partir de la **100e transaction du mois**) |

> La part variable s'applique **par mois** : les 100 premières transactions du mois d'un vendeur sont couvertes par le fixe, les suivantes déclenchent la commission variable. Le "fixe" couvre l'accès au paiement en ligne ; la part variable rémunère la plateforme au-delà du seuil.

### 1.3 Public cible

- **Acheteurs** : particuliers souhaitant acheter des **pâtisseries** artisanales, en retrait sur place.
- **Vendeurs particuliers (amateurs)** : particuliers préparant des pâtisseries à domicile, sous conditions réglementaires.
- **Vendeurs professionnels** : artisans pâtissiers / commerçants (SIRET) en règle.
- **Administrateurs** de la plateforme.

### 1.4 Objectifs

- Fournir un cahier des charges complet et priorisé.
- Mettre en avant la **conformité réglementaire** (critique pour la niche alimentaire).
- Découper le projet en phases (MVP → v2).
- Lister les prérequis techniques et les risques.

---

## 2. Cadre réglementaire (section majeure)

> ⚠️ **Avertissement** : ce document est un support de réflexion, **pas un avis juridique**. La validation finale doit être faite par un avocat spécialisé en droit alimentaire et droit des plateformes avant tout développement et lancement.

### 2.1 Obligations transverses (toute activité)

| Référence | Exigence | Impact plateforme |
|---|---|---|
| **RGPD** (UE 2016/679) | Protection des données personnelles des utilisateurs | Consentement, politique de confidentialité, registre, DPA avec sous-traitants, droit d'accès/suppression |
| **LCEN** | Mentions légales, identification des vendeurs professionnels, hébergeur | Page mentions légales, affichage identité des pros, procédure de retrait |
| **DSA** (UE 2022/2065) | Règlement des services numériques | Canal de signalement des contenus illicites, transparence de la modération, point de contact |
| **CGU / CGV** | Conditions d'utilisation et de vente | Documents juridiques opposables, règles de la marketplace |

**Obligatoire dès le jour 1** — non négociable.

### 2.2 Hygiène & sécurité alimentaire (cœur de la niche)

La vente de produits "fait maison" est **strictement encadrée** :

| Référence | Exigence | Impact plateforme |
|---|---|---|
| **Règlement CE 852/2004** (paquet hygiène) | Principes HACCP pour les opérateurs | Vérifier la formation HACCP des vendeurs |
| **Arrêté du 28 juin 2016** | Préparation de denrées alimentaires à domicile ("foyers") | Les particuliers peuvent céder des denrées **sous conditions** : déclaration, hygiène |
| **Formation hygiène alimentaire** | Obligation de formation pour les établissements | Exiger une **attestation de formation** |
| **Déclaration d'activité** | Déclaration obligatoire auprès des services de l'État | Exiger la **preuve de déclaration** |
| **Règlement CE 178/2002** | Traçabilité (une étape amont, une étape aval) | Champs traçabilité / provenance obligatoires |

**Points de vigilance opérationnels :**
- **Produits d'origine animale** : les pâtisseries contiennent généralement des œufs, du lait, du beurre, de la crème (d'origine animale). Selon la nature et le volume, un **agrément sanitaire** peut être requis pour les opérateurs. → Exiger l'agrément le cas échéant ou restreindre les vendeurs concernés.
- **Retrait sur place** : la plateforme ne gère **pas la livraison** — le client se déplace. Cela **lève la contrainte de chaîne du froid à la livraison**, mais pas celle de la **conservation / température** entre la préparation et le retrait (responsabilité du vendeur, formalisée dans les CGU).
- **Amateur vs activité lucrative** : une vente régulière à but lucratif bascule en activité professionnelle (SIRET, CGV, TVA). → Distinguer les statuts et les restreindre.

### 2.3 Étiquetage & information du consommateur

| Référence | Exigence |
|---|---|
| **Règlement INCO (UE 1169/2011)** | Liste d'ingrédients, **allergènes** (obligatoires et mis en évidence), valeurs nutritionnelles, **DLC / DLUO**, conditions de conservation, dénomination de vente, nom/adresse de l'opérateur |

→ Ces champs doivent être **obligatoires** dans le formulaire d'annonce, pas optionnels.

### 2.4 Paiement en ligne (choix "plateforme intermédiaire")

> ⚠️ **Point à fort impact.** Le modèle retenu est : **la plateforme encaisse puis reverse au vendeur** (plutôt qu'un paiement direct P2P).

| Référence | Exigence | Impact |
|---|---|---|
| **LCB-FT** (lutte contre le blanchiment) | Devoir de vigilance renforcé, **déclaration TRACFIN** en cas de soupçon | La plateforme, en tant que tiers de confiance détenant les fonds, porte la responsabilité de la conformité |
| **Stripe Connect** | Onboarding KYC des vendeurs délégué | Stripe vérifie identité + IBAN de chaque vendeur |
| **Statut financier** | Intermédiation en opérations de paiement | Valider avec un avocat si un statut agréé (PSP) est requis selon les volumes |

**Deux modes Stripe Connect à trancher :**
- **Separate charges and transfers** : la plateforme encaisse, prélève sa commission, reverse. (correspond au choix "plateforme intermédiaire")
- **Destination charges** : les fonds vont directement sur le compte Stripe du vendeur, avec frais de plateforme.

→ Recommandation : valider le mode et le statut juridique avec un avocat **avant** de coder l'intégration paiement.

### 2.5 Responsabilité de la plateforme

- **Devoir de vigilance** sur les vendeurs et leurs justificatifs.
- **Retrait de contenu** illicite / non conforme (signalement, modération).
- Absence de statut de "propriétaire des produits" : la plateforme est un **intermédiaire**, à formaliser dans les CGU pour limiter la responsabilité du fait des produits.

### 2.6 Conclusion sur la conformité

| Aspect | Obligatoire ? | Porteur |
|---|---|---|
| RGPD | ✅ Oui | Plateforme |
| LCEN / DSA / CGU-CGV | ✅ Oui | Plateforme |
| KYC vendeurs (identité/IBAN) | ✅ Oui (via Stripe) | Stripe Connect |
| Hygiène / HACCP / déclaration / traçabilité | ✅ Oui (vendeur) | **Plateforme = vérification & contrôle** |
| Agrément sanitaire | ⚠️ Selon produit | Vendeur, contrôlé par la plateforme |
| LCB-FT / TRACFIN | ⚠️ Selon statut & volume | Plateforme (à valider juridiquement) |

---

## 3. Acteurs & parcours

### 3.1 Acheteur (visiteur / inscrit)

- Naviguer / rechercher / filtrer les annonces (avec/sans compte).
- Consulter une fiche produit (photos, description, allergènes, DLC, conservation, statut vendeur).
- Contacter le vendeur via la **messagerie interne**.
- Commander et payer en ligne (Stripe) **ou** convenir d'une rencontre directe.
- Signaler un contenu / une annonce.

### 3.2 Vendeur particulier (amateur)

- Créer un compte.
- **Passer le parcours de conformité** : déclarer son activité, fournir attestation de formation HACCP.
- S'abonner (Abonnement A) pour publier.
- Publier des annonces (champs obligatoires réglementaires).
- Optionnellement s'abonner à l'Abonnement B pour le paiement en ligne.
- Gérer ses annonces, ses ventes, ses revenus.

### 3.3 Vendeur professionnel

- Créer un compte pro (SIRET, raison sociale).
- Fournir les documents (agrément sanitaire si applicable, CGV).
- Même parcours que l'amateur + affichage d'identité pro obligatoire.
- Gestion de la TVA le cas échéant.

### 3.4 Administrateur

- **Valider / rejeter les dossiers de conformité** des vendeurs.
- Modérer les annonces et signalements.
- Gérer les abonnements et les reversements.
- Consulter des rapports (ventes, transactions, conformité).

---

## 4. Fonctionnalités fonctionnelles

### 4.1 Gestion des annonces (alimentaires)

- CRUD annonce : titre, description, photos, catégorie, prix, localisation, statut (pro/amateur).
- **Champs réglementaires obligatoires** :
  - Liste d'ingrédients
  - **Allergènes** (liste normalisée — crucial pour la pâtisserie : gluten, œufs, lait, fruits à coque, etc.)
  - **DLC / DLUO**
  - Conditions de conservation / température
  - Provenance / traçabilité
  - Dénomination de vente
- Catégories restreintes : catégories **pâtisserie** (gâteaux, viennoiseries, biscuits, desserts frais...), blocage des produits nécessitant un agrément non fourni, restriction des produits dont la conservation n'est pas garantie jusqu'au retrait.
- Recherche, filtres (catégorie, localisation, prix, pro/amateur), tri.
- Statuts d'annonce : brouillon, en attente de validation, publiée, suspendue, vendue, supprimée.

### 4.2 Comptes, rôles & conformité vendeur

- Inscription / connexion (email + mot de passe sécurisé, 2FA en v2).
- Rôles : acheteur, vendeur amateur, vendeur pro, admin.
- **Parcours de conformité vendeur** (fonctionnalité centrale) :
  - Dépôt de documents (déclaration d'activité, attestation HACCP, agrément sanitaire si besoin, SIRET pour les pros).
  - **Validation manuelle par l'admin** avant autorisation de publication.
  - Blocage automatique des vendeurs non conformes.
  - Renouvellement / expiration des documents.
- Tableau de bord vendeur : annonces, ventes, revenus, abonnements, documents.

### 4.3 Abonnements & paiement de la plateforme

- **Abonnement A** (mise en vente) : active la publication.
- **Abonnement B** (paiement Stripe) : fixe + variable (>100 transactions).
- Gestion via **Stripe Billing** : création de produits/prix, facturation récurrente, renouvellement, annulation, relances.

### 4.4 Paiement en ligne & commandes (Stripe Connect)

- Onboarding Stripe Connect des vendeurs (KYC délégué à Stripe).
- **Mode plateforme intermédiaire** : encaissement → commission plateforme → reverse au vendeur.
- Suivi de commande : statuts (payée, en préparation, expédiée, livrée, annulée, remboursée).
- Gestion des remboursements.
- **Politique d'annulation / no-show** :
  - **Paiement en ligne** : commande **non annulable** (pas de remboursement de principe). Le vendeur conserve le paiement.
  - **Paiement en cash** : l'arrangement entre vendeur et client est de la **responsabilité du vendeur** ; la plateforme n'intervient pas.
  - Règle à formaliser dans les CGU et à afficher dans le tunnel de commande.
- **Pas d'escrow en v1** (l'argent n'est pas bloqué jusqu'à confirmation) → à prévoir en v2.

### 4.5 Messagerie interne

- Conversation acheteur ↔ vendeur par annonce.
- Notifications (email + in-app).
- Conservation et modération possible des échanges.

### 4.6 Favoris, notifications & signalement

- Favoris / alertes sur recherches.
- Signalement d'annonces, de messages, de vendeurs.
- Historique de navigation (v2).

### 4.7 Back-office admin

- Validation des dossiers de conformité.
- Modération des annonces et signalements.
- Gestion des utilisateurs et abonnements.
- Rapports : ventes, transactions, revenus, conformité.
- Paramétrage des catégories autorisées / restreintes.

---

## 5. Prérequis techniques & stack (recommandation)

### 5.1 Principes

- **Web responsive** (adaptation aux écrans mobiles) mais **conçu d'abord pour desktop** (non mobile-first).
- Architecture modulaire, prête à évoluer.

### 5.2 Stack suggérée (à valider ensemble)

| Brique | Suggestion |
|---|---|
| Backend | Node.js (NestJS/Express) **ou** Laravel (PHP) |
| Frontend | React / Next.js |
| Base de données | PostgreSQL |
| Hébergement | VPS ou PaaS (ex. Heroku, Railway, AWS) |
| Paiement | **Stripe Connect** (vendeurs) + **Stripe Billing** (abonnements) |
| Comptabilité | **Qonto** (tenue des comptes, RIB, virements) |
| Email | Service transactionnel (Resend, Mailgun, SES) |
| Géocodage | API (ex. OpenStreetMap/Nominatim, Google Maps) |
| Stockage images | S3 / CDN (ex. Cloudflare R2, AWS S3) |
| Auth | Session + JWT, password hashing (bcrypt/argon2) |

### 5.3 Intégrations externes

1. **Stripe Connect** — onboarding KYC vendeurs, encaissement, reversements.
2. **Stripe Billing** — abonnements A et B (fixe + variable).
3. **Qonto** — virements / comptabilité (connecter les flux, pas de paiement direct).
4. **Email** — notifications transactionnelles.
5. **Géocodage** — localisation des annonces.
6. **Stockage images** — photos des annonces et documents de conformité.

---

## 6. Sécurité & conformité opérationnelle

- Hachage et salage des mots de passe, protection CSRF/XSS/SQLi, HTTPS partout.
- Rôles et permissions stricts (RBAC) côté back-office.
- Chiffrement des données sensibles.
- Journalisation des actions d'administration et de modération.
- Sauvegardes régulières de la base et des fichiers.
- Conformité RGPD : minimisation, consentement, DPA avec Stripe/Qonto/sous-traitants, registre des traitements.
- **Stockage sécurisé des documents de conformité** (agréments, déclarations) — accès restreint.

---

## 7. Exigences non-fonctionnelles

- **Performance** : temps de réponse corrects, pagination, optimisation images (CDN).
- **SEO** : pages publiques indexables (fiches produits, catégories).
- **Accessibilité** : respect des bonnes pratiques (contrastes, clavier, ARIA).
- **Disponibilité** : cible de disponibilité (ex. 99 %), monitoring, alerting.
- **Traçabilité** : logs des transactions et des actions de conformité.

---

## 8. Découpage en phases

### Phase 1 — MVP (fonctionnel et conforme)

- Comptes & rôles, inscription vendeur.
- **Parcours de conformité vendeur minimal** (dépôt de documents + validation admin + blocage).
- Abonnement A (mise en vente) via Stripe Billing.
- Annonces (champs réglementaires obligatoires, catégories restreintes).
- Recherche / filtres / fiche produit.
- Messagerie interne.
- Paiement en ligne via Stripe Connect (mode plateforme intermédiaire), sans escrow.
- Retrait sur place (mise en relation simple, réservation/commande à retirer chez le vendeur).
- Signalement + back-office minimal (modération, validation).
- Conformité : RGPD (mention légale, consentement), CGU/CGV, LCEN/DSA basique.

### Phase 2 — v2

- **Abonnement B complet** (fixe + variable >100 transactions) si non livré en v1.
- Escrow (séquestre) jusqu'à confirmation de réception.
- Réputation / avis vendeurs & acheteurs.
- Alertes / favoris / notifications avancées.
- Renouvellement automatique des documents de conformité.
- Rapports admin avancés.

### Backlog (plus tard)

- Applications natives iOS/Android.
- Paiement fractionné multi-vendeurs (panier).
- API publique.
- Internationalisation / multi-devises (hors périmètre : France uniquement).

---

## 9. Risques & questions ouvertes

### 9.1 Risques majeurs

| Risque | Gravité | Atténuation |
|---|---|---|
| **Faisabilité juridique de la vente de pâtisseries "fait maison"** | Haute | Retrait sur place, restrictions catégorielles, avis d'avocat |
| **Statut de paiement "plateforme intermédiaire"** (LCB-FT, TRACFIN, statut financier) | Haute | Valider le mode Stripe Connect + avis d'avocat |
| **Non-conformité des vendeurs** (absence d'agrément / HACCP, produits d'origine animale) | Haute | Blocage à l'inscription, validation admin, contrôles |
| **Conservation / température entre préparation et retrait** | Moyenne | CGU, responsabilité du vendeur, bonnes pratiques affichées |
| Responsabilité de la plateforme du fait des produits | Moyenne | CGU, rôle d'intermédiaire, signalement |
| Coût d'acquisition de vendeurs conformes | Moyenne | Ciblage des artisans/consommateurs locaux |

### 9.2 Questions à trancher

1. **Tarification des abonnements** : montants du forfait A, du fixe et du variable de l'abonnement B.
2. La part variable de l'abonnement B s'applique **à partir de la 100e transaction du mois** — confirmé. Quel montant ?
3. Quelles **catégories de pâtisseries** sont **autorisées / restreintes / interdites** (ex. crème pâtissière, desserts frais vs secs) ?
4. **Retrait sur place** : pas de livraison. **Règle d'annulation** : si le client a **payé en ligne**, la commande n'est **pas annulable** (no refund de principe). S'il paie **en cash**, l'arrangement relève de la **responsabilité du vendeur** (la plateforme ne s'en mêle pas). → À décliner dans les CGU et à afficher dans le tunnel de commande.
5. Confirmation juridique : statut financier de la plateforme + responsabilité alimentaire (produits d'origine animale).
6. Le "forfait unique" de l'abonnement A inclut-il un nombre d'annonces illimité ?
7. Compte acheteur : gratuit, création libre (recommandé).

---

## 10. Conclusion

Le projet est **faisable** sur le plan technique et commercial, mais sa viabilité **repose sur la maîtrise du volet réglementaire alimentaire** (pâtisseries contenant des produits d'origine animale) et sur le **contrôle de conformité des vendeurs**, qui doivent être traités comme des fonctionnalités de premier ordre, pas comme des options. Le choix du **retrait sur place (pas de livraison)** simplifie nettement le volet chaîne du froid. Les principales incertitudes juridiques portent sur :
1. le cadre de la vente de pâtisseries "fait maison" (produits d'origine animale, agrément sanitaire selon le cas) ;
2. le statut financier lié au paiement "plateforme intermédiaire".

Il est recommandé de **consulter un avocat spécialisé** avant de finaliser le développement du MVP.
