import numpy as np
import matplotlib.pyplot as plt
from random import randint


#y=[0, 0.0625, 0.25, 0.5625, 1, 1.5625, 2.25, 3.0625, 4, 5.0625, 6.25, 7.5625, 9]


x=[i for i in range(100)]
texperience=[0,10,20,30,40,50,60,70,80,90,99]
experience=[1,3,7,15,25,37,42,47,52,53,54]

N0=1
rmin=0
rmax=1
Kmin=50
Kmax=70

def f(x,N0,r,K):
    y=[]
    y.append(N0)
    h=1
    i=0
    
    while len(y)<len(x):
        y.append(r*y[i]*(1-y[i]/K)*h+y[i])
        i+=1
    
    return y
        
def carre(y,z):
    carre=0
    for i in range(len(y)):
        carre+=(y[i]-z[i])**2
    return carre


def minimize(x,texperience,experience,rmin,rmax,Kmin,Kmax,N0):
    a=np.linspace(rmin,rmax, 200)
    b=np.linspace(Kmin,Kmax, 200)
    maxi,aopt,bopt=1000000,0,0
    for i in range(len(a)):
            for j in range(len(b)):
                z=f(x,N0,a[i],b[j])
                zpart=[]
                for l in range(len(x)):
                    
                    if x[l] in texperience:
                        
                        zpart.append(z[l])
                
                calcul=carre(experience,zpart)
                
                if calcul<maxi:
                    maxi=calcul
                    
                    aopt,bopt=a[i],b[j]
    return([float(aopt),float(bopt)])

res=minimize(x,texperience,experience,rmin,rmax,Kmin,Kmax,N0)
aopt=res[0]
bopt=res[1]
print("L'équation est dN/dt=",aopt,"*N*(1-N/",bopt,")" )

zf=f(x,N0,aopt,bopt)


plt.subplot(2,1,1)
plt.plot(texperience,experience,"ob")

plt.subplot(2,1,2)
plt.plot(x,zf)
plt.plot(texperience,experience,"ob")
plt.title("droite minimisée")
