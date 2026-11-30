#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Fri Dec 13 15:44:55 2024

@author: scott
"""
import matplotlib.pyplot as plt
import numpy as np
from math import*
z=np.linspace(2.7,1,5000)
zz=np.linspace(1,1,5000)


x=[i for i in range(2000)]
a=[sqrt(300*i) for i in  range(250)]
y=[]
i=0
while i<250:
    y.append(a[i])
    y.append(-i)
    i+=1
    
    
i=0
while i<250:    
    y.append(a[len(a)-1-i])
    y.append(-250-i)
    i+=1

i=0
while i<250:
    y.append(a[i])
    y.append(-500+i)
    i+=1
    
    
i=0
while i<250:    
    y.append(a[len(a)-1-i])
    y.append(-250+i)
    i+=1


plt.plot(x,y)
plt.show()
print("aaaaa")