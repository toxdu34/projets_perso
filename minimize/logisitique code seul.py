#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Sat Dec 21 21:09:42 2024

@author: scott
"""

import matplotlib.pyplot as plt
from random import randint

#y=[f(x+h)-f(x)]/h
#==> f(x+h)= r*x*(1-x/K)*h+f(x)

#r*x(1-x/K)
N0=1
x=[i for i in range(100)]

r,K=0.1,50

def f(x,N0,r,K):
    y=[]
    y.append(N0)
    h=1
    i=0
    while len(y)<len(x):
        y.append(r*y[i]*(1-y[i]/K)*h+y[i])
        i+=1
    return y
        
y=(f(x,N0,r,K))

plt.plot(x,y)

 
texperience=[0,10,20,30,40,50,60,70,80,90,99]
experience=[1,3,7,15,25,37,42,47,48,48,49]

plt.plot(texperience,experience,"ob")
plt.show()   


