#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Fri Nov 29 10:30:45 2024

@author: scott
"""
from math import *
import matplotlib.pyplot as plt

T=4
x=[0.01*i for i in range((1000))]
y=[1*sin(2*pi*i/T)+1*cos(2*pi*i/T)+0.5*sin(2*pi*i/(T*0.1))+0.5*cos(2*pi*i/(T*0.1)) for i in x]



plt.plot(x,y)
plt.show()