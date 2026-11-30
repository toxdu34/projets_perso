#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Fri Nov 29 16:21:24 2024

@author: scott
"""

from math import *
import matplotlib.pyplot as plt
print("L\'expresion est de la forme a*sin(2*pi*x/T)+a[i]*cos(2*pi*x/T)")
nb=int(input("nb ?"))
a=[]
b=[]
T=[]



for i in range(1,nb+1):
    ai,bi,Ti="a"*i,"b"*i,"T"*i
    a.append(float(input(ai)))
    b.append(float(input(bi)))
    T.append(float(input(Ti)))
    


X=[0.01*i for i in range((1000))]
Y=[]
for x in X:
    y=0
    for i in range(nb):
        y+=a[i]*sin(2*pi*x/T[i])+b[i]*cos(2*pi*x/T[i])
    Y.append(y)

plt.plot(X,Y)
plt.show())