import React from 'react';
import { createNativeStackNavigator } from '@react-navigation/native-stack';
import LoginScreen from '@/screens/loginscreen';

// Initialize navigators
const Stack = createNativeStackNavigator();
/**
 * The authentication stack navigator.
 * This navigator is used for the login flow.
 */
export default function AuthStack({ setIsLoggedIn, token, refreshToken }) {
  return (
    <Stack.Navigator
      screenOptions={{
        headerShown: false, // Hide header for login screen
        contentStyle: { backgroundColor: '#f0f4f8' },
      }}>
      <Stack.Screen name="Login">
        {props => <LoginScreen {...props} setIsLoggedIn={setIsLoggedIn} token={token} refreshToken = {refreshToken}  />}
      </Stack.Screen>
    </Stack.Navigator>
  );
};