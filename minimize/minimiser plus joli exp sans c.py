#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Thu Dec 19 21:05:21 2024

@author: scott
"""

#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Thu Dec 19 19:25:07 2024

@author: scott
"""

#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Fri Dec 13 12:33:49 2024

@author: scott
"""

import numpy as np
import matplotlib.pyplot as plt
from random import randint
from math import *

x=[0, 0.25, 0.5, 0.75, 1, 1.25, 1.5, 1.75, 2, 2.25, 2.5, 2.75, 3]
y=[0, 0.0625, 0.25, 0.5625, 1, 1.5625, 2.25, 3.0625, 4, 5.0625, 6.25, 7.5625, 9]

#y=[2*elt+0.2 *randint(-20,20) for elt in x]
expmin=0
expmax=1.5
foismin=0
foismax=1.5

def carre(y,z):
    carre=0
    for i in range(len(y)):
        carre+=(y[i]-z[i])**2
    return carre


def minimize(x,y,expmin,expmax,foismin,foismax):
    a=np.linspace(foismin,foismax, 200)
    b=np.linspace(expmin,expmax, 200)
    maxi,aopt,bopt=1000,0,0
    
    for i in range(len(a)):
        for j in range(len(b)):
            
            
            z=[a[i]*exp(b[j]*elt) for elt in x]
            calcul=carre(y,z)
            
            if calcul<maxi:
                maxi=calcul
                aopt,bopt=a[i],b[j]
    return([float(aopt),float(bopt)])
res=minimize(x,y,expmin,expmax,foismin,foismax)
aopt=res[0]
bopt=res[1]
print("L'éqution de la droite est y=",aopt,"*exp(",bopt,"x)" )

e=[exp(elt) for elt in x]
z=[aopt*exp(bopt*elt) for elt in x]


plt.subplot(2,1,1)
plt.plot(x,y,"ob")
plt.plot(x,e,"black")
plt.title("Droite y=exp(x)")

plt.subplot(2,1,2)
plt.plot(x,y,"ob")
plt.plot(x,z,"red")
plt.title("droite minimisée")
