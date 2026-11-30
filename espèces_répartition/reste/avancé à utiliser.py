#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Mon Nov 11 16:35:14 2024

@author: scott
"""
import matplotlib.pyplot as plt
import numpy as np
from math import*


A=[["AAA","B","C"],["A",5,6],["AAA",8,9],["D",14,15],["E",2,4],["F",3,5],["G",5,6]]
#print(A)
A=np.array(A)

#Garder que le nom des espèces  #colonne 7 à remplacer
esp=[]
for i in range(len(A)):
    esp.append(A[i][0])
print(esp)

#CALCUL DE LA DISTANCE   #14 et 15e colonne

long_lat=[
[43.65404496,3.92777042],
[43.65406967,3.92774306],
[43.6540586,3.92774528],
[43.65405399,3.92773569],
[43.65405907,3.92773438],
[43.65404811,3.92773079],
[43.65404154,3.927746]]

point_loc=[]
for i in range(len(long_lat)):
    point_loc.append(sqrt(long_lat[i][0]**2*long_lat[i][1]**2))
print(point_loc)
distance_finale=[]
for i in range(len(point_loc)):
    distance_finale.append(point_loc[i]-point_loc[0])
print("distance finaaaaaal",distance_finale)






# Graphe
dejavu=[]
nbesp=0
final=[]

for i in range(len(esp)):
    if esp[i] in dejavu:
        final.append(nbesp)
    else :
        nbesp+=1
        dejavu.append(esp[i])
        final.append(nbesp)

X,Y= distance_finale,final
print(X)

plt.plot(X,Y)
plt.show()


