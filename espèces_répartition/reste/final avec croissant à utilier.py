import matplotlib.pyplot as plt
import numpy as np
from math import*
# liste des espèces

A=[["AAA","B","C"],["A",5,6],["AAA",8,9],["D",14,15],["E",2,4],["F",3,5],["G",5,6]]
#print(A)
A=np.array(A)

#Création liste des espèces esp (colonne 7 en vrai)
esp=[]
for i in range(len(A)):
    esp.append(A[i][0])
print(esp)

#CALCUL DE LA DISTANCE   #14 et 15e colonne  ppeler long_lat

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

    #création tableau avec loclisation point et espèce
tableau_non_classe=[[0 for i in range(2)]for i in range(len(point_loc))]
print(tableau_non_classe)
for i in range(len(point_loc)):
    tableau_non_classe[i][0]=point_loc[i]
    tableau_non_classe[i][1]=esp[i]
print("\n\naaaaaa",tableau_non_classe,"\n\n")

#tri tableau en croissant points localisation  (et espèce suit)

for i in range(len(tableau_non_classe)-1):
    for j in range(len(tableau_non_classe)-1):
        if tableau_non_classe[j]>tableau_non_classe[j+1]:
            tableau_non_classe[j],tableau_non_classe[j+1]=tableau_non_classe[j+1],tableau_non_classe[i]
print(tableau_non_classe)
           
    # changement en distance finale (par rapport au plus petit)
distance_finale=[]
for i in range(len(tableau_non_classe)):
    distance_finale.append(tableau_non_classe[i][0]-tableau_non_classe[0][0])
print("distance finaaaaaal",distance_finale)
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

