import { PSSLDatatable } from '@/components/pssldatatable';
import InputField from '@/components/ui/InputField';
import AppFetch from '@/constants/appfetch';
import AppSecStorage from '@/constants/appsecstorage';
import { AppDB } from '@/constants/database/appdb.native';
import { useAppDb } from '@/constants/database/useAppDb';
import { useSettingsDAO } from '@/dao/schoolregister/SettingsDAO';
import { useStudentDAO, StudentDAO } from '@/dao/schoolregister/StudentDAO';
import { useDebounceFxn } from '@/hooks/useDebaunceFxn';
import { useDebounce } from '@/hooks/useDebounce';
import { useFocusEffect } from 'expo-router';
import { reload } from 'expo-router/build/global-state/routing';
import * as React from 'react';
import { View, Text, StyleSheet, TextInput, Button, TouchableOpacity, ActivityIndicator, Modal } from 'react-native';

/**
 * A simple Settings screen component for the drawer.
 */
export default function StudentsScreen() {
  const [username, setUsername] = React.useState('');
  const [password, setPassword] = React.useState('');
  const settingsDao = useSettingsDAO();
  const studentDao = useStudentDAO();
  const db:AppDB = useAppDb();
  const [students, setStudents] = React.useState([]);
  const [reloadstudents, setReloadStudents] = React.useState(true);

  let timerId;

  // const [studentDao, setStudentDao] = React.useState<StudentDAO | undefined>(undefined);
  

  //Editting variables
  const [stFullname, setStFullname] = React.useState('');
  const [stMobile, setStMobile] = React.useState('');
  const [stEmail, setStEmail] = React.useState('');
  const [stUsername, setStUsername] = React.useState('');
  const [stPassword, setStPassword] = React.useState('');
  const [stConfirmPassword, setStConfirmPassword] = React.useState('');
  const [stInCollege, setStInCollege] = React.useState(0);
  const [stCloseText, setStCloseText] = React.useState('Cancel');
  const [formError, setFormError] = React.useState('');
  const [formSuccess, setFormSuccess] = React.useState('');

  const resetStudentForm = () => {
    setStFullname('');
    setStMobile('');
    setStEmail('');
    setStUsername('');
    setStPassword('');
    setStConfirmPassword('');
    setStInCollege(0);
    setStUsernameError('');
    setFrmError(false);
  };

  const closeStudentForm = () => {
    resetStudentForm();
    setMdShowNewStudent(false);
    setStCloseText('Cancel');
  };

  const saveStudent = (st:any) => {
    // if(frmError) {
    //   console.error('Form has errors, cannot save student');
    //   throw new Error('Please fix the errors in the form before saving.');
    // }
    // db.insert('students', {
    //   fullname: st.fullname, 
    //   mobile: st.mobile,
    //   email: st.email,
    //   username: st.username,
    //   password: st.password,
    //   incollege: st.inCollege ? 1 : 0
    // })
    // .then(dt => {
    //   console.log('Student saved successfully to table:', dt);
    //   setReloadStudents(!reloadstudents);
    // });
      // Refresh the students lis
    // AppFetch.instance.post('v1/schoolregister/?action=addstudent', {
    //   fullname: st.fullname, 
    //   mobile: st.mobile,
    //   email: st.email,
    //   username: st.username,
    //   password: st.password,
    //   incollege: st.inCollege ? 1 : 0
    // }, { 'xclient': `${username}:${password}` })
    // .then(dt => {
    //   console.log('Student saved successfully:', dt);
    //   return dt;
    // }
    // )
    // .catch(err => {
    //   console.error('Error saving student:', err);
    //   throw new Error('Error saving student: ' + err.message);
    // }
    // );
  }

  const [frmError, setFrmError] = React.useState(false);
  const [stUsernameError, setStUsernameError] = React.useState('');

  const [mdShowNewStudent, setMdShowNewStudent] = React.useState(false);

  React.useEffect(() => {
    const fetchCredentials = async () => {
      try {
        const storedUsername = await AppSecStorage.instance.getItem('username');
        const storedPassword = await AppSecStorage.instance.getItem('password');
        setUsername(storedUsername || '');
        setPassword(storedPassword || '');
      } catch (error) {
        console.error('Error fetching credentials:', error);
      }
    };

    fetchCredentials();
  }, []);

  const debounceusr = useDebounce(stUsername, 500);

  React.useEffect(() => {
    const checkUsernameAvailability =  () => {
      if (debounceusr.length < 3) {
        setStUsernameError('');
        setFrmError(false);
        return;
      }
      try {
        AppFetch.instance.post('v1/schoolregister/?action=checkusername', { username: debounceusr }, { 'xclient': `${username}:${password}` })
        .then(dt=>{
          console.log(dt)
          if (dt?.length === 0) {
            setStUsernameError('');
            setFrmError(false);
          } else {
            setStUsernameError('Username is already taken');
            setFrmError(true);
          }
        })
        .catch(err => {
          console.error('Error checking username availability:', err);
          setStUsernameError('Error checking username availability');
          setFrmError(true);
        });
        
      } catch (error) {
        console.error('Error checking username availability:', error);
        setStUsernameError('Error checking username availability');
        setFrmError(true);
      }
    };

    checkUsernameAvailability();
  }
  , [debounceusr]);



  const getPasswordError = () => {
    if(!stPassword)
      return '';
    let err = [];
    if (stPassword && stPassword.length < 8) {
       err.push('Password must be at least 8 characters long');
    }
    if (stPassword && !/[A-Z]/.test(stPassword)) {
      err.push('Password must contain at least one uppercase letter');
    }
    if (stPassword && !/[a-z]/.test(stPassword)) {
      err.push('Password must contain at least one lowercase letter');
    }
    if (stPassword && !/[0-9]/.test(stPassword)) {
      err.push('Password must contain at least one number');
    }
    if (stPassword && !/[!@#$%^&*(),.?":{}|<>]/.test(stPassword)) {
      err.push('Password must contain at least one special character !@#$%^&*(),.?":{}|<>');
    }
    if (err.length > 0) {
      // setFrmError(true);
      return err.join(',\n');
    }
    // setFrmError(false);
    return '';
  };



  if(db === null || username === '' || password === '' ) {
    return (
      <View style={styles.screen}> 
        <ActivityIndicator size="large" color="#0000ff" />
      </View>
    );
  }

  return (
    <View style={styles.screen}>
      <PSSLDatatable conf = {{
        columns: [
            { label: 'ID', data: 'id', sortable: false,flex: 1},
            { label: 'Full Name', data: 'fullname', sortable: true,edit: true, create: true, flex: 2 },
            { label: 'Username', data: 'username', sortable: true,edit: false, create: true, flex: 2 },
            { label: 'Password', data: 'password', visible: false, create:true,edit:false},
            { label: 'Mobile#', data: 'mobile', sortable: true, edit: true, create: true, flex: 2 },
            { label: 'Email', data: 'email', sortable: true, edit: true, create: true, flex: 3 },
            { label: 'In College', data: 'incollege', sortable: true, flex: 1, render: (type,item,row)=>{
              return <Text>{item == 1 ? 'No' : 'Yes'}</Text>;
            }},
        ],
        // ajax:{
        //   url: 'v1/schoolregister/?action=viewstudents',
        //   method: 'POST',
        //   headers: {
        //     'xclient': `${username}:${password}`
        //   }
        // },
        // data: students,
        datasource : studentDao,
        buttons: [
          // {
          //   label: 'Add Student',
          //   action: () => {
          //     // Handle add student action
          //     console.log('Add Student button clicked');
          //     setMdShowNewStudent(true);
          //   }
          // },
          // {
          //   label: 'Import Students',
          //   action: () => {
          //     // Handle import students action
          //     console.log('Import Students button clicked');
          //   }
          // }
        ],
        allowAdd: true,
        allowEdit: true,
        allowDelete: true,
        onAdd: (row) => {
          console.log('Adding new student:', row);
          // setStFullname(row.fullname || '');
          // setStMobile(row.mobile || '');
          // setStEmail(row.email || '');
          // setStUsername(row.username || '');
          // setStPassword(row.password || '');
          saveStudent(row);
        },
        onEdit: (row) => {
          console.log('Editing student:', row);
          // setStFullname(row.fullname || '');
          // setStMobile(row.mobile || '');
          // setStEmail(row.email || '');
          // setStUsername(row.username || '');
          // setStPassword(row.password || '');
          // setMdShowNewStudent(true);
          saveStudent(row);
        },
        onDelete: (row)=>{
          console.log('Deleting a student:',row);
          saveStudent(row);
        }
      }}
      />
      <Modal
        visible={mdShowNewStudent}
        transparent={true}
        animationType="slide"
        onRequestClose={() => setMdShowNewStudent(false)}
      >
        <View style={{ flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: 'rgba(0,0,0,0.5)' }}>
          <View style={{ width: '80%', backgroundColor: '#fff', padding: 20, borderRadius: 10 }}>
            <Text style={{ fontSize: 18, marginBottom: 20 }}>Add New Student</Text>
            {formError ? <Text style={{ color: 'red', marginBottom: 10 }}>{formError}</Text> : null}
            {formSuccess ? <Text style={{ color: 'green', marginBottom: 10 }}>{formSuccess}</Text> : null}
            <InputField
              placeholder="Full Name"
              value={stFullname}
              onChange={setStFullname}
              label='Full Name'
              labelStyle={{ fontSize: 16, marginBottom: 5 }}
            />
            <InputField
              placeholder="Mobile Number"
              value={stMobile}
              onChange={setStMobile}
              label='Mobile Number'
              labelStyle={{ fontSize: 16, marginBottom: 5 }}
            />
            <InputField
              placeholder="Email"
              value={stEmail}
              onChange={setStEmail}
              label='Email'
              labelStyle={{ fontSize: 16, marginBottom: 5 }}
            />
            <InputField
              placeholder="Username"
              value={stUsername}
              onChange={setStUsername}
              label='Username'
              labelStyle={{ fontSize: 16, marginBottom: 5 }}
              error={stUsernameError}
            />
            <InputField
              placeholder="Password"
              value={stPassword}
              onChange={setStPassword}
              label='Password'
              labelStyle={{ fontSize: 16, marginBottom: 5 }}
              type='password'
              error={getPasswordError()}
            />
            <InputField
              placeholder="Re-Enter Password"
              value={stConfirmPassword}
              onChange={setStConfirmPassword}
              label='Re-Enter Password'
              labelStyle={{ fontSize: 16, marginBottom: 5 }}
              type='password'
              error={stConfirmPassword && stConfirmPassword !== stPassword?'Passwords do not match':''}
            />
            <View style={{ flexDirection: 'row' }}>
              <View style={{ flex: 1, marginRight: 5 }}></View>
              <TouchableOpacity
                style={{ backgroundColor: '#f00', padding: 10, borderRadius: 5, marginRight: 5 }}
                onPress={closeStudentForm}
              >
                <Text style={{ color: '#fff', textAlign: 'center' }}>{stCloseText}</Text>
              </TouchableOpacity>
              <TouchableOpacity
                style={{ backgroundColor: '#00ff00', padding: 10, borderRadius: 5 }}
                onPress={saveStudent}
              >
                <Text style={{ color: '#fff', textAlign: 'center' }}>Save</Text>
              </TouchableOpacity>
            </View>
          </View>
        </View>
      </Modal>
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