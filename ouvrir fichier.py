#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Thu Feb 20 20:34:08 2025

@author: scott
"""

import os

fichier="/home/scott/Documents/projets info/aa.txt"
os.system(f"xdg-open '{fichier}'")

continuer=input("appuyez sur entrée lorsque vous avez modifié et enregistré le document (ou 0 pour quitter)")
if continuer!="0":

    fichier="/home/scott/Documents/projets info/aa.txt"

fichier=open(fichier,"r",  encoding='utf-8')
a=fichier.read()

a.split("\n")
print(a)
