#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Fri Nov 29 14:11:37 2024

@author: scott
"""

#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Fri Nov 29 10:30:45 2024

@author: scott
"""
from math import *
import matplotlib.pyplot as plt
nb=int(input("nb ?"))
A=[]
a=[]
T=[]
t=[]
for i in range(nb):
    A.append(float(input("A")))
    a.append(float(input("a")))
    T.append(float(input("T")))
    t.append(float(input("t")))
    

x=[0.01*i for i in range((1000))]
y=[A[i]*sin(2*pi*i/T[i])+a[i]*cos(2*pi*i/t[i])   for i in range(nb) for i in ran]


plt.plot(x,y)
plt.show()