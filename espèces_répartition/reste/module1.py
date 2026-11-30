# Créé par Nous, le 17/07/2024 en Python 3.7

import matplotlib.pyplot as plt
import numpy as np
#importer le dossier sous nom initial

esp=["A","B","C","B","A","E"]
dist=[1,2,3,4,5,6]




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

X,Y= dist,final
print(X)

plt.plot(X,Y)
plt.show()


