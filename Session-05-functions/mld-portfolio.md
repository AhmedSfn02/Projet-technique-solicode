# MLD – Portfolio

## 1. PROFIL

- **id_profil** (PK)
- nom
- statut
- titre
- phrase_accroche
- description
- image
- image_alt
- cv

## 2. COMPETENCE

- **id_competence** (PK)
- titre
- description
- icone

## 3. TECHNOLOGIE

- **id_technologie** (PK)
- nom

## 4. COMPETENCE_TECHNOLOGIE

- **id_competence** (PK, FK)
- **id_technologie** (PK, FK)

## 5. PROJET

- **id_projet** (PK)
- titre
- description
- image
- image_alt
- lien

## 6. PROJET_TECHNOLOGIE

- **id_projet** (PK, FK)
- **id_technologie** (PK, FK)

## 7. LIEN_SOCIAL

- **id_lien_social** (PK)
- titre
- url
- icone

## 8. LIEN_CONTACT

- **id_lien_contact** (PK)
- titre
- url
- classe

---

## Relations entre les tables

- Un profil peut présenter plusieurs compétences.
- Une compétence peut être associée à plusieurs technologies.
- Une technologie peut être utilisée dans plusieurs compétences.
- Un projet peut utiliser plusieurs technologies.
- Une technologie peut être utilisée dans plusieurs projets.
- Un profil peut posséder plusieurs liens sociaux.
- Un profil peut posséder plusieurs liens de contact.

## Associations

- COMPETENCE (1,N) — COMPETENCE_TECHNOLOGIE
- TECHNOLOGIE (1,N) — COMPETENCE_TECHNOLOGIE
- PROJET (1,N) — PROJET_TECHNOLOGIE
- TECHNOLOGIE (1,N) — PROJET_TECHNOLOGIE
- PROFIL (1,N) — LIEN_SOCIAL
- PROFIL (1,N) — LIEN_CONTACT