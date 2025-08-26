import { AppDB } from '@/constants/database/appdb';
import { useAppDb } from '@/constants/database/useAppDb';
import { useSettingsDAO } from '@/dao/schoolregister/SettingsDAO';
import React, { use } from 'react';
import { View, Text, StyleSheet } from 'react-native';


/**
 * The Home screen component.
 * This is the main screen of the application after a user logs in.
 */
export default function HomeScreen() {
  const [db, setDb] = React.useState<AppDB | null>(null);
  // const settingsDao = useSettingsDAO();

  React.useEffect(() => {
    const initializeDatabase = async () => {
      try {
        console.log('Initializing database...');
        AppDB.getInstance()
          .then((appDb: AppDB) => {
            console.log('Database instance created successfully.');
            setDb(appDb);
            console.log('Dropping tables...');
            appDb.dropTable('students');
            appDb.dropTable('settings');
          });
      } catch (error) {
        console.error('Error initializing database:', error);
      }
    }
    initializeDatabase();
  },[]); 
  return (
    <View style={styles.screen}>
      <Text style={styles.screenTitle}>Home Screen</Text>
      <Text style={styles.subtitle}>
        Open the drawer from the left to navigate.
      </Text>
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
  subtitle: {
    fontSize: 16,
    color: '#666',
  },
});