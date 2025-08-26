import { DarkTheme, DefaultTheme } from '@react-navigation/native';
import { useFonts } from 'expo-font';
import { Stack } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import 'react-native-reanimated';

import { useColorScheme } from '@/hooks/useColorScheme';
import React, { useState } from 'react';
import { NavigationContainer } from '@react-navigation/native';
import AppDrawer from '@/navigators/appdrawer';
import AuthStack from '@/navigators/authstack';
import { Platform } from 'react-native';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { ThemeProvider } from '@/theme/ThemeContext';

const queryClient = new QueryClient();


export default function RootLayout() {
  const colorScheme = useColorScheme();
  const [isLoggedIn, setIsLoggedIn] = useState(false);
  const [loaded] = useFonts({
    SpaceMono: require('../assets/fonts/SpaceMono-Regular.ttf'),
  });

  let APIBASE = 'http://localhost:37000/dev/api/';
  
  if (Platform.OS === 'android') {
    APIBASE = 'http://10.0.2.2:37000/dev/api/';
  }
  const [token, setToken] = useState('');

  if (!loaded) {
    // Async font loading only occurs in development.
    return null;
  }

  const refreshToken = async () => {
    try {
      const response = await fetch(APIBASE + 'admin/login/', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({ username: 'admin', password: 'admin' }),
      });
      if (!response.ok) {
        throw new Error('Failed to refresh token');
      }
      const data = await response.json();
      if (!data.token) {
        throw new Error('No token received');
      }
      console.log('Token refreshed successfully:', data.token);
      setToken(data.token);
      return data.token;
    } catch (error) {
      console.error('Error refreshing token:', error);
    }
  };

  return (
    <QueryClientProvider client={queryClient}>
      <ThemeProvider>
        {isLoggedIn ? (
          <AppDrawer setIsLoggedIn={setIsLoggedIn} token={token} setToken = {setToken} />
        ) : (
          <AuthStack setIsLoggedIn={setIsLoggedIn} token={token} refreshToken = {refreshToken}  />
        )}
      </ThemeProvider>
    </QueryClientProvider>
  );
}

