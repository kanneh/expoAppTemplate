const InputFieldProps = {
    type: { type: String, default: 'text' },
    placeholder: { type: String, default: '' },
    value: { type: String, default: '' },
    onChange: { type: Function, default: () => {} },
    onBlur: { type: Function, default: () => {} },
    onFocus: { type: Function, default: () => {} },
    disabled: { type: Boolean, default: false },
    error: { type: String, default: '' },
    className: { type: String, default: '' },
    style: { type: Object, default: () => ({}) },
    autoFocus: { type: Boolean, default: false },
    maxLength: { type: Number, default: 255 },
    minLength: { type: Number, default: 0 },
    required: { type: Boolean, default: false },
    pattern: { type: String, default: '' },
    readOnly: { type: Boolean, default: false },
    inputMode: { type: String, default: 'text' },
    spellCheck: { type: Boolean, default: true },
    autoComplete: { type: String, default: 'off' },
    size: { type: Number, default: 20 },
    label: { type: String, default: '' },
    labelClass: { type: String, default: '' },
    labelStyle: { type: Object, default: () => ({}) },
    inputContainerStyle: { type: Object, default: () => ({}) }, // Style for the input container
    icon: { type: String, default: '' },
    iconClass: { type: String, default: '' },
    iconStyle: { type: Object, default: () => ({}) },
    iconPosition: { type: String, default: 'left' }, // 'left' or 'right'
    showPasswordToggle: { type: Boolean, default: false },
    passwordToggleIcon: { type: String, default: 'eye' }, // Icon for password toggle
    passwordToggleIconClass: { type: String, default: '' },
    passwordToggleIconStyle: { type: Object, default: () => ({}) },
    passwordToggleOn: { type: Boolean, default: false }, // State for password visibility
    onPasswordToggle: { type: Function, default: () => {} }, // Function to handle password toggle
    debounceTime: { type: Number, default: 300 }, // Debounce time for input changes
    debounce: { type: Boolean, default: false }, // Whether to debounce input changes
    validate: { type: Function, default: () => true }, // Custom validation function
    validationMessage: { type: String, default: '' }, // Custom validation message
    autofocus: { type: Boolean, default: false }, // Whether to autofocus the input
    inputRef: { type: Object, default: null }, // Reference to the input element
    onKeyDown: { type: Function, default: () => {} }, // Function to handle key down events
    onKeyUp: { type: Function, default: () => {} }, // Function to handle key up events
    onKeyPress: { type: Function, default: () => {} }, // Function to handle key press events
    onPaste: { type: Function, default: () => {} }, // Function to handle paste events
    onCopy: { type: Function, default: () => {} }, // Function to handle copy events
    onCut: { type: Function, default: () => {} }, // Function to handle cut events
    onFocusChange: { type: Function, default: () => {} }, // Function to handle focus change
    onInput: { type: Function, default: () => {} }, // Function to handle input events
    onChangeText: { type: Function, default: () => {} }, // Function to handle text change
    onSubmitEditing: { type: Function, default: () => {} }, // Function to handle submit editing
    onSelectionChange: { type: Function, default: () => {} }, // Function to handle selection change
    onTouchStart: { type: Function, default: () => {} }, // Function to handle touch start events
    onTouchEnd: { type: Function, default: () => {} }, // Function to handle touch end events
    onTouchMove: { type: Function, default: () => {} }, // Function to handle touch move events
    onTouchCancel: { type: Function, default: () => {} }, // Function to handle touch cancel events
    onMouseDown: { type: Function, default: () => {} }, // Function to handle mouse down events
    onMouseUp: { type: Function, default: () => {} }, // Function to handle mouse up events
    onMouseOver: { type: Function, default: () => {} }, // Function to handle mouse over events
    onMouseOut: { type: Function, default: () => {} }, // Function to handle mouse out events
    onMouseMove: { type: Function, default: () => {} }, // Function to handle mouse move events
    onMouseEnter: { type: Function, default: () => {} }, // Function to handle mouse enter events
    onMouseLeave: { type: Function, default: () => {} }, // Function to handle mouse leave events
    onContextMenu: { type: Function, default: () => {} }, // Function to handle context menu events
    onDrag: { type: Function, default: () => {} }, // Function to handle drag events
    onDragStart: { type: Function, default: () => {} }, // Function to handle drag start events
    onDragEnd: { type: Function, default: () => {} }, // Function to handle drag end events
    onDragEnter: { type: Function, default: () => {} }, // Function to handle drag enter events
    onDragLeave: { type: Function, default: () => {} }, // Function to handle drag leave events
    onDragOver: { type: Function, default: () => {} }, // Function to handle drag over events
    onDrop: { type: Function, default: () => {} }, // Function to handle drop events
    onCompositionStart: { type: Function, default: () => {} }, // Function to handle composition start events
    onCompositionEnd: { type: Function, default: () => {} }, // Function to handle composition end events
    onCompositionUpdate: { type: Function, default: () => {} }, // Function to handle composition update events
    onScroll: { type: Function, default: () => {} }, // Function to handle scroll events
    onWheel: { type: Function, default: () => {} }, // Function to handle wheel events
    onResize: { type: Function, default: () => {} }, // Function to handle resize events
    onAnimationStart: { type: Function, default: () => {} }, // Function to handle animation start events
    onAnimationEnd: { type: Function, default: () => {} }, // Function to handle animation end events
    onAnimationIteration: { type: Function, default: () => {} }, // Function to handle animation iteration events
    onTransitionEnd: { type: Function, default: () => {} }, // Function to handle transition end events
    onDragStartCapture: { type: Function, default: () => {} }, // Function to handle drag start capture events
    onDragEndCapture: { type: Function, default: () => {} }, // Function to handle drag end capture events
    onDragEnterCapture: { type: Function, default: () => {} }, // Function to handle drag enter capture events
}

import React, { useState } from 'react';
import PropTypes from 'prop-types';
import { View, TextInput, Text, StyleSheet } from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { useDebounce } from '@/hooks/useDebounce'; // Assuming you have a custom hook for debouncing
import { useTheme } from '@/theme/ThemeContext';

export default function InputField({
    type = 'text',
    placeholder = '',
    value = '',
    onChange = (vl) => {},
    onBlur = () => {},
    onFocus = () => {},
    disabled = false,
    error = '',
    className = '',
    style = {},
    autoFocus = false,
    maxLength = 255,
    minLength = 0,
    required = false,
    pattern = '',
    readOnly = false,
    inputMode = 'text',
    spellCheck = true,
    autoComplete = 'off',
    size = 20,
    label = '',
    labelClass = '',
    labelStyle = {},
    icon = '',
    iconClass = '',
    iconStyle = {},
    iconPosition = 'left',
    showPasswordToggle = false,
    passwordToggleIcon = 'eye',
    passwordToggleIconClass = '',
    passwordToggleIconStyle = {},
    passwordToggleOn = false,
    onPasswordToggle = () => {},
    inputContainerStyle = {},
}) {
    
  const theme = useTheme();
  const debouncedValue = useDebounce(value, 100);
  const [focused,setFocus] = useState(false);

  return (
      <View style={debouncedValue && debouncedValue != ""?[styles.container, style,{
            borderColor: focused ? theme.colors.primary : theme.colors.Border,
            borderWidth: 1,
            borderRadius: 5,
            position: 'relative',
            paddingBottom: 5
      }]:[styles.container, style]}>
          {debouncedValue && debouncedValue != "" &&label ? <Text style={debouncedValue && debouncedValue != ""?[styles.label, labelStyle,{
            color: focused ? theme.colors.primary : '#333',
            fontSize: 16,
            fontWeight: 'bold',
            position: 'absolute',
            top: -11,
            left: 10,
            marginBottom: 30,
            backgroundColor: '#ffffff',
            paddingHorizontal: 5,
          }]:[styles.label, labelStyle]}>{label}</Text> : null}
          <View style={debouncedValue && debouncedValue != ""?[styles.inputContainer, inputContainerStyle,{
                marginTop: 6,
            }]:[styles.inputContainer, inputContainerStyle,{
                marginTop: 6,
                borderColor: focused ? theme.colors.primary : theme.colors.Border,
                borderWidth: 1,
                borderRadius: 5,
            }]}>
              {icon && iconPosition === 'left' ? (
                  <Ionicons name={icon} style={[styles.icon, iconStyle]} />
              ) : null}
              <TextInput
                  style={focused?[styles.input,{
                    outline: 'none',
                  }]:[styles.input]}
                  value={debouncedValue}
                  placeholder={placeholder}
                  placeholderTextColor='#99999955'
                  onChangeText={onChange}
                  onBlur={()=>{setFocus(false),onBlur()}}
                  onFocus={()=>{setFocus(true),onFocus()}}
                  editable={!disabled && !readOnly}
                  secureTextEntry={type === 'password' && !passwordToggleOn}
                  autoFocus={autoFocus}
                  maxLength={maxLength}
                  minLength={minLength}
                  required={required}
                  pattern={pattern}
                  inputMode={inputMode}
                  spellCheck={spellCheck}
                  autoComplete={autoComplete}
              />
              {icon && iconPosition === 'right' ? (
                  <Ionicons name={icon} style={[styles.icon, iconStyle]} />
              ) : null}
              {showPasswordToggle && type === 'password' ? (
                  <Ionicons
                      name={passwordToggleOn ? 'eye-off' : passwordToggleIcon}
                      style={[styles.icon, passwordToggleIconStyle]}
                      onPress={onPasswordToggle}
                  />
              ) : null}
          </View>
          {error ? <Text style={[styles.errorText, theme.errorTextStyle]}>{error}</Text> : null}
      </View>
  );
}
InputField.propTypes = InputFieldProps;
const styles = StyleSheet.create({
    container: {
        marginBottom: 16,
    },
    label: {
        fontSize: 16,
        marginBottom: 8,
        color: '#333',
    },
    inputContainer: {
        flexDirection: 'row',
        alignItems: 'center',
        // borderWidth: 1,
        // borderColor: '#ccc',
        // borderRadius: 4,
        // padding: 5,
        backgroundColor: '#fff',
    },
    input: {
        flex: 1,
        fontSize: 16,
        color: '#333',
        padding: 8, // Padding for better touch targets
        borderRadius: 4,
        backgroundColor: '#fff',
    },
    inputFocus: {
        borderColor: '#007bff', // Change border color on focus
        boxShadow: '0 0 0 2px rgba(255, 0, 119, 0.25)', // Add a subtle shadow on focus
    },
    icon: {
        fontSize: 20,
        color: '#666',
        marginHorizontal: 8,
        // Add hover styles if needed
        ':hover': {
            color: '#333', // Change icon color on hover
        },
    },
    errorText: {
        color: '#ff0000',
        fontSize: 14,
        marginTop: 4,
    },
});
// Add any additional styles for the component