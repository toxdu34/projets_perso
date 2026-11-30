#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Sat Nov  9 20:14:17 2024

@author: scott
"""

nom_fichier = open("depart.csv", "r", encoding="utf-8")    # ouverture du fichier
liste_lignes = nom_fichier.readlines()  # lecture de toutes les lignes
nom_fichier.close()

print(liste_lignes)