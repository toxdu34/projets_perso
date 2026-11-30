#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Mon Nov 11 18:02:12 2024

@author: scott
"""

import matplotlib.pyplot as plt
import numpy as np
from math import*
#talbeau total

debut=[["AAA","B","C",43.65404496,3.92777042,0,0],
   ["I",5,6,43.65406967,3.92774306,0,0],
   ["AAA",8,9,43.6540586,3.92774528,0,0],
   ["D",14,15,43.65405399,3.92773569,0,0],
   ["E",2,4,43.65405907,3.92773438,0,0],
   ["F",3,5,43.65404811,3.92773079,0,0],
   ["G",5,6,43.65404154,3.927746,0,0]
]


# Garder nom, long, lat et celle après et enlever le reste 
element_a_enlever=[1,2]

for i in range(len(element_a_enlever)):
        debut=np.delete(debut,element_a_enlever[i]-i,1)
print("debut",debut)
#Maintenant : espèce, long, lat, localisation, distance

#Distance

for i in range(len(debut)):
    debut[i][3]=sqrt(float(debut[i][1])**2*float(debut[i][2])**2)
print(debut,"\n")

##########PB est array!!

#tri tableau en croissant points localisation  (et espèce suit)

for i in range(len(debut)):
    for j in range(len(debut)-1):
        
        if float(debut[j][3])>float(debut[j+1][3]):
            debut[j],debut[j+1]=debut[j+1],debut[j]
print(debut)

"""
    # changement en distance finale (par rapport au plus petit)
for i in range(len(tableau_non_classe)):
    tableau_non_classe[i][3]=(float(tableau_non_classe[i][3])-float(tableau_non_classe[0][3]))
print("\nAAIIA",tableau_non_classe)
    #extraction espèces dans le nouvel ordre
espece_finale=[]
for i in range(len(tableau_non_classe)):
    espece_finale.append(tableau_non_classe[i][1])
print("espèce finaaaaaaale",espece_finale)
    



# Graphe
dejavu=[]
nbesp=0
final=[]

for i in range(len(esp)):
    if espece_finale[i] in dejavu:
        final.append(nbesp)
    else :
        nbesp+=1
        dejavu.append(espece_finale[i])
        final.append(nbesp)

X,Y= distance_finale,final
print(X)

plt.plot(X,Y)
plt.show()
"""
