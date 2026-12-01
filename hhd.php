#include <stdio.h>
#include <stdlib.h>
#include <string.h>

// Structure pour représenter la date de naissance
typedef struct {
    int jour;
    int mois;
    int annee;
} Date;

// Structure de base pour représenter un étudiant
typedef struct {
    char nom[31];       // Chaîne de 30 caractères maximum
    int identifiant;    // Un entier
    float note;         // Un réel
    Date date_naissance;// De type Date
} EtudiantBase;