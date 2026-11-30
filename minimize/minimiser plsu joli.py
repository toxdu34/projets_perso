#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Fri Dec 13 12:33:49 2024

@author: scott
"""

import numpy as np
import matplotlib.pyplot as plt
from random import randint


x=[0,1,2,3,4,5,6,7,8,9,10,11,12]
y=[0,1.1,2.1,2.5,4.1,5.9,6.1,7.8,7.9,8,10.14,11.1,12.9]
#y=[2*elt+0.2 *randint(-20,20) for elt in x]
pentemin=0
pentemax=5
bmin=-2
bmax=2

def carre(y,z):
    carre=0
    for i in range(len(y)):
        carre+=(y[i]-z[i])**2
    return carre


def minimize(x,y,pentemin,pentemax,bmin,bmax):
    a=np.linspace(pentemin,pentemax, 700)
    b=np.linspace(bmin,bmax, 700)
    maxi,aopt,bopt=1000,0,0
    
    for i in range(len(a)):
        for j in range(len(b)):
            
            
            z=[a[i]*elt+b[j] for elt in x]
            calcul=carre(y,z)
            
            if calcul<maxi:
                maxi=calcul
                aopt,bopt=a[i],b[j]
    return([float(aopt),float(bopt)])
res=minimize(x,y,pentemin,pentemax,bmin,bmax)
aopt,bopt=res[0], res[1]
print("L'éqution de la droite est y=",aopt,"*x+",bopt)

dte=[elt for elt in x]
z=[aopt*elt+bopt for elt in x]

plt.subplot(2,1,1)
plt.plot(x,y,"ob")
plt.plot(x,dte,"black")
plt.title("Droite y=x")

plt.subplot(2,1,2)
plt.plot(x,y,"ob")
plt.plot(x,z,"red")
plt.title("droite minimisée")

