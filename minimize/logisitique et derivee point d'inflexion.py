#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Fri Dec 27 21:30:59 2024

@author: scott
"""
import matplotlib.pyplot as plt

N0=1
x=[i for i in range(100)]

r,K=0.1,100

def f(x,N0,r,K):
    y=[]
    d=[]
    y.append(N0)
    #d.append(0)
    h=1
    i=0
    while len(y)<len(x):
        d.append(r*y[i]*(1-y[i]/K))
        y.append(r*y[i]*(1-y[i]/K)*h+y[i])
        
        i+=1
    d.append(r*y[len(y)-1]*(1-y[len(y)-1]/K))
    return y,d
res=f(x,N0,r,K)
y=res[0]
d=res[1]

max=0
i=0
while d[i]>max:
    max=d[i]
    i+=1
point_inflexion_abcisse=i-1
dte_pt_infl=[y[point_inflexion_abcisse] for i in range(len(y))]


plt.subplot(4,1,1)
plt.plot(x,y)
plt.title("Population N")
plt.xlabel("Temps")
plt.ylabel("N")

plt.subplot(4,1,2)
plt.plot(x,d)
plt.plot(point_inflexion_abcisse,d[point_inflexion_abcisse],"o")
plt.axvline(x=point_inflexion_abcisse, color='red', linestyle='--')
plt.title("Taux de croissance")
plt.xlabel("Temps")
plt.ylabel("dN/dt")
plt.show()

plt.subplot(4,1,3)
plt.plot(x,y)
plt.plot(point_inflexion_abcisse,y[point_inflexion_abcisse],"o")
plt.axvline(x=point_inflexion_abcisse, color='red', linestyle='--')
plt.plot(x,dte_pt_infl ,linestyle="--")
plt.title("Population N")
plt.xlabel("Temps")
plt.ylabel("N")

plt.subplot(4,1,4)
plt.plot(y,d)
plt.plot(point_inflexion_abcisse,d[point_inflexion_abcisse],"o")
plt.axvline(x=point_inflexion_abcisse, color='red', linestyle='--')
plt.title("Taux de croissance en fonction de N")
plt.xlabel("N")
plt.ylabel("dN/dt")

        


