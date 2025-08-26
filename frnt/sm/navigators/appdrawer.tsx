import React from 'react';
import { Text, StyleSheet, TouchableOpacity } from 'react-native';
import { NavigationContainer } from '@react-navigation/native';
import { createNativeStackNavigator } from '@react-navigation/native-stack';
import { createDrawerNavigator } from '@react-navigation/drawer';
import AppSecStorage from '@/constants/appsecstorage';

import HomeScreen from '@/screens/homescreen';
import SettingsScreen from '@/screens/settingsscreen';
import StudentsScreen from '@/screens/studentsScreen';
/**
 * The main app drawer navigator.
 * This navigator contains the core screens of the app and a slide-out menu.
 */


const Drawer = createDrawerNavigator();

export default function AppDrawer({ setIsLoggedIn, token, setToken }) {
  return (
    <Drawer.Navigator
      initialRouteName="Home"
      screenOptions={{
        headerStyle: {
          backgroundColor: '#4a90e2',
        },
        headerTintColor: '#fff',
        drawerActiveTintColor: '#4a90e2',
        drawerLabelStyle: {
          fontSize: 16,
        },
      }}>
      <Drawer.Screen name="Home" component={HomeScreen} />
      <Drawer.Screen name="Students" component={StudentsScreen} />
      <Drawer.Screen name="Settings" component={SettingsScreen} />
      <Drawer.Screen name="Logout" options={{ title: 'Logout' }}>
        {props => (
          <TouchableOpacity
            style={{ padding: 15, marginHorizontal: 20 }}
            onPress={() => {
              AppSecStorage.instance.setItem('username', '');
              AppSecStorage.instance.setItem('password', '');
              setToken('');
              setIsLoggedIn(false);
            }}
          >
            <Text style={{ fontSize: 16, color: 'red' }}>Logout</Text>
          </TouchableOpacity>
        )}
      </Drawer.Screen>
    </Drawer.Navigator>
  );
};

