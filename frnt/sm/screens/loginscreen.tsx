import React, { use, useEffect, useState } from 'react';
import { View, Text, TextInput, TouchableOpacity, StyleSheet, Platform } from 'react-native';
import AppSecStorage from '@/constants/appsecstorage';
import AppFetch from '@/constants/appfetch';

/**
 * The Login screen component.
 * It contains a simple form with username and password inputs and a login button.
 * The login button updates the authentication state to simulate a successful login.
 */

export default function LoginScreen({ setIsLoggedIn, token, refreshToken }) {
  const [username, setUsername] = useState('admin');
  const [password, setPassword] = useState('admin');
  const [error, setError] = useState('');
  const [isLoading, setIsLoading] = useState(false);
  const [countTokenRefresh, setCountTokenRefresh] = useState(0);

  let APIBASE = 'http://localhost:37000/dev/api/';

  if(Platform.OS === 'android'){
    APIBASE = 'http://10.0.2.2:37000/dev/api/';
  }

  // A mock login function that changes the authentication state
  const handleLogin = async(evt,refreshed = 0,uname='',upass='') => {
    setIsLoading(true);
    setError('');
    if ((!username || !password) && (!uname || !upass)) {
      setError('Please enter both username and password');
      setIsLoading(false);
      return;
    }
    let ruser = username || uname;
    let rpass = password || upass;
    try {
      const data = await AppFetch.instance.post('v1/accounts/?action', { ruser, rpass }, {
        'xclient': `${ruser}:${rpass}`
      }, true);
      if (data.error) { 
        let erp = data.error.toString().split(':');
        // console.log('Error response:', erp);
        if (erp[0] === 'A001') {
          // console.log(refreshed);
          
          if (refreshed < 3) {
            return handleLogin(evt,refreshed+1,uname,upass);
          } else {
            throw new Error('Maximum token refresh attempts reached. '+refreshed);
          }
        }else{
          throw new Error(data.error || 'Login failed');
        }
      }
      // console.log('Login successful:', data);
      setIsLoading(false);
      // console.log('Attempting to log in with:', ruser, rpass);
      await AppSecStorage.instance.setItem('username', ruser);
      await AppSecStorage.instance.setItem('password', rpass);
      setIsLoggedIn(true);
    } catch (err) {
      setError(err.message);
      setIsLoading(false);
      return;
    }
  };

  useEffect(() => {
    const initialize = async () => {
      try {
        // console.log('Checking login status...');
        
        // Check if the user is already logged in
        let uname = await AppSecStorage.instance.getItem('username');
        let pword = await AppSecStorage.instance.getItem('password');
        // console.log('Stored username:', uname);
        // console.log('Stored password:', pword);

        if (uname && pword) {
          setUsername(uname);
          setPassword(pword);
          await handleLogin(null, 0, uname, pword);
        } else {
          // console.log('No stored credentials found, prompting for login.');
        }
      } catch (error) {
        console.error('Error checking login status:', error);
      }
    };
    initialize();
  }, []);

  return (
    <View style={styles.container}>
      <Text style={styles.title}>Welcome!</Text>
      {error && <Text style={{ color: 'red' }}>{error}</Text>}
      <Text style={{ marginBottom: 20 }}>Please log in to continue</Text>
      <View style={styles.inputContainer}>
        <TextInput
          style={styles.input}
          placeholder="Username"
          value={username}
          onChangeText={setUsername}
          autoCapitalize="none"
        />
        <TextInput
          style={styles.input}
          placeholder="Password"
          value={password}
          onChangeText={setPassword}
          secureTextEntry
        />
      </View>
      <TouchableOpacity style={styles.button} onPress={handleLogin}>
        <Text style={styles.buttonText}>Login</Text>
      </TouchableOpacity>
    </View>
  );
};

// --- STYLES ---
const styles = StyleSheet.create({
  container: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    backgroundColor: '#f0f4f8',
    padding: 20,
  },
  title: {
    fontSize: 32,
    fontWeight: 'bold',
    color: '#333',
    marginBottom: 40,
  },
  inputContainer: {
    width: '100%',
    marginBottom: 20,
  },
  input: {
    width: '100%',
    backgroundColor: '#fff',
    paddingHorizontal: 15,
    paddingVertical: 10,
    borderRadius: 10,
    marginBottom: 15,
    fontSize: 16,
    borderWidth: 1,
    borderColor: '#ddd',
  },
  button: {
    backgroundColor: '#4a90e2',
    width: '100%',
    padding: 15,
    borderRadius: 10,
    alignItems: 'center',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.25,
    shadowRadius: 3.84,
    elevation: 5,
  },
  buttonText: {
    color: '#fff',
    fontWeight: 'bold',
    fontSize: 18,
  },
});