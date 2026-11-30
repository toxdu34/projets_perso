#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Thu Nov 14 13:19:55 2024

@author: scott
"""

import matplotlib.pyplot as plt
import numpy as np
from math import*
#talbeau total


fichier = open("/home/scott/Documents/espèces_répartition/depart.csv","r", encoding="utf-8") # ouverture du fichier
entete = fichier.readline()     # lecture de la première ligne

data = fichier.readlines()    # lecture du reste du fichier

fichier.close()
cleaned_data = []
for item in data:
    # Supprimer les apostrophes simples et doubles ainsi que '\n', puis découper en liste
    cleaned_data.extend(item.replace("'", "").replace('"', '').replace("\n", "").split(","))

# Afficher le résultat

debut=[[] for i in range(4000)]

i,j=0,0
for i in range(len(cleaned_data)):
    if cleaned_data[i]!='':
        debut[i].append(cleaned_data[j])
        debut[i].append(float(cleaned_data[j+1]))
        debut[i].append(float(cleaned_data[j+2]))
        debut[i].append(0)
        i+=1
        j+=3
        print(i)
print(debut)
"""
debut=[["AAA","B","C",43.65404496,3.92777042,0,0],
   ["I",5,6,43.65406967,3.92774306,0,0],
   ["AAA",8,9,43.6540586,3.92774528,0,0],
   ["D",14,15,43.65405399,3.92773569,0,0],
   ["E",2,4,43.65405907,3.92773438,0,0],
   ["F",3,5,43.65404811,3.92773079,0,0],
   ["G",5,6,43.65404154,3.927746,0,0]
]
"""
"""

#Maintenant : espèce, long, lat, localisation, distance

#Créer une matrice avec espèce, localisation (puis distance)

for i in range(len(debut)):
    debut[i][3]=sqrt(float(debut[i][1])**2*float(debut[i][2])**2)
print(debut,"\n")

final=[[0 for i in range(2)] for i in range(len(debut))]
for i in range(len(debut)):
    final[i][0]=debut[i][0]
    final[i][1]=float(debut[i][3])
print("final = ", final)

# Classement croissant

for i in range(len(final)):
    for j in range(len(final)-1):
        if final[j][1]>final[j+1][1]:
            final[j], final[j+1]=final[j+1], final[j]
print("trié",final)

# Distance à la place de licalisation => espèce, distance
enlever=final[0][1]
for i in range(len(final)):
    final[i][1]=final[i][1]-enlever
    print(final[i][1])

distance=[]
dejavu=[]
nbesp=0
tot=[]

for i in range(len(final)):
    if final[i][0] in dejavu:
        tot.append(nbesp)
    else :
        nbesp+=1
        dejavu.append(final[i][0])
        tot.append(nbesp)

for i in range(len(final)):
    distance.append(final[i][1])
    

X,Y= distance,tot

plt.plot(X,Y)
plt.show()


"""
