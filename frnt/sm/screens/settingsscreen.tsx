import React, { useState } from 'react';
import { View, Text, StyleSheet, TextInput, Button, TouchableOpacity } from 'react-native';

/**
 * A simple Settings screen component for the drawer.
 */
export default function SettingsScreen() {
  return (
    <View style={styles.screen}>
      <Text style={styles.screenTitle}>Settings</Text>
    </View>
  );
};

// --- STYLES ---
const styles = StyleSheet.create({
  screen: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    backgroundColor: '#fff',
  },
  screenTitle: {
    fontSize: 24,
    fontWeight: 'bold',
    marginBottom: 10,
  },
});