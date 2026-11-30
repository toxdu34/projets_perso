#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Sat Nov 23 17:28:15 2024

@author: scott
"""

#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Sat Nov 23 16:30:43 2024

@author: scott
"""

import matplotlib.pyplot as plt
import numpy as np
from math import*

nombre=['0','1','2','3','4','5','6','7','8','9',1,2,3,4,5,6,7,8,9]

fichier = open("/home/scott/Documents/projets info/espèces_répartition/148.csv","r", encoding="utf-8") # ouverture du fichier
entete = fichier.readline()     # lecture de la première ligne

data = fichier.readlines()    # lecture du reste du fichier

fichier.close()
cleaned_data = []
for item in data:
    # Supprimer les apostrophes simples et doubles ainsi que '\n', puis découper en liste
    cleaned_data.extend(item.replace("'", "").replace('"', '').replace("\n", "").split(","))
# Afficher le résultat


                ##########à changer
numerocase=70
le_mauvais=cleaned_data[(numerocase-2) *3+1]


#calcul de la taille de debut
LongCalcul=0
i,j=0,1
while j<len(cleaned_data):
    if cleaned_data[j]!=le_mauvais:
        if cleaned_data[j][0] in nombre:
            LongCalcul+=1            
            i+=1
            j+=3
        else: 
            j+=1
    else: 
            j+=1

debut=[[] for i in range(LongCalcul)]


i,j=0,1
while i<len(debut):
    if cleaned_data[j]!=le_mauvais:
        if cleaned_data[j][0] in nombre:
            debut[i].append(cleaned_data[j-1])
            debut[i].append(float(cleaned_data[j]))
            debut[i].append(float(cleaned_data[j+1]))
            debut[i].append(0)
            i+=1
            j+=3
        else: 
            j+=1
    else: 
            j+=1

        

#Maintenant : espèce, long, lat, localisation, distance

#Créer une matrice avec espèce, localisation (puis distance)

for i in range(len(debut)):
    debut[i][3]=sqrt(float(debut[i][1])**2*float(debut[i][2])**2)


final=[[0 for i in range(2)] for i in range(len(debut))]
for i in range(len(debut)):
    final[i][0]=debut[i][0]
    final[i][1]=float(debut[i][3])


# Classement croissant

for i in range(len(final)):
    for j in range(len(final)-1):
        if final[j][1]>final[j+1][1]:
            final[j], final[j+1]=final[j+1], final[j]


# Distance à la place de licalisation => espèce, distance
enlever=final[0][1]
for i in range(len(final)):
    final[i][1]=final[i][1]-enlever
    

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
plt.xlabel("distance")
plt.ylabel("nombre d'espèces")
plt.title("Évolution du nombre d'espèces en fonction de la distance")
plt.show() 
        
        
print("nombre espèces :", tot)
print("\n\n distance : =",distance) 


        