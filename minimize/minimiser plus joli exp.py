
import numpy as np
import matplotlib.pyplot as plt
from math import exp

x=[0, 0.25, 0.5, 0.75, 1, 1.25, 1.5, 1.75, 2, 2.25, 2.5, 2.75, 3]
y=[0, 0.0625, 0.25, 0.5625, 1, 1.5625, 2.25, 3.0625, 4, 5.0625, 6.25, 7.5625, 9]
y=[exp(elt)+1 for elt in x]

#y=[2*elt+0.2 *randint(-20,20) for elt in x]
expmin=0.5
expmax=1.5
foismin=0.5
foismax=1.5
admin=0
admax=2

def carre(y,z):
    carre=0
    for i in range(len(y)):
        carre+=(y[i]-z[i])**2
    return carre


def minimize(x,y,expmin,expmax,foismin,foismax,admin,admax):
    a=np.linspace(foismin,foismax, 300)
    b=np.linspace(expmin,expmax, 300)
    c=np.linspace(admin,admax, 300)
    maxi,aopt,bopt=10000,0,0
    
    for i in range(len(a)):
        for j in range(len(b)):
            for k in range(len(c)):
            
            
                    z=[a[i]*exp(b[j]*elt)+ c[k] for elt in x]
                    calcul=carre(y,z)
            
            if calcul<maxi:
                maxi=calcul
                aopt,bopt,copt=a[i],b[j],c[j]
    return([float(aopt),float(bopt),float(copt)])
res=minimize(x,y,expmin,expmax,foismin,foismax,admin,admax)
aopt=res[0]
bopt=res[1]
copt=res[2]
print("L'éqution de la droite est y=",aopt,"*exp(",bopt,"x) +",copt)

e=[exp(elt) for elt in x]
z=[aopt*exp(bopt*elt)+copt for elt in x]    
zz=[aopt*exp(bopt*elt) for elt in x]

plt.subplot(3,1,1)
plt.plot(x,y,"ob")
plt.plot(x,e,"black")
plt.title("Droite y=exp(x)")

plt.subplot(3,1,2)
plt.plot(x,y,"ob")
plt.plot(x,z,"red")
plt.title("droite minimisée")

plt.subplot(3,1,3)
plt.plot(x,y,"ob")
plt.plot(x,zz,"red")
plt.title("droite minimisée sans C")

