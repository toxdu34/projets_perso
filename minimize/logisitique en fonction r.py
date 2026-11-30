
import numpy as np
import matplotlib.pyplot as plt
from random import randint
from math import *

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
        


R=[0.1,0.2,0.5,0.05]
#R=input("Donnez la liste de R séparés par des virgules")
#R=[float(x.strip()) for x in R.split(",")]
for elt in R:
    y=(f(x,N0,elt,K))
    plt.plot(x, y, label=f"R = {elt}")
    
plt.legend()
plt.show()
    