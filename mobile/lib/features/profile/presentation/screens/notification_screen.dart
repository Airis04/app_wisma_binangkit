import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_preferences/shared_preferences.dart';

// Notification settings state
class NotificationSettings {
  final bool generalNotification;
  final bool sound;
  final bool vibrate;
  final bool appUpdate;
  final bool newServiceAvailable;
  final bool newTipsAvailable;

  NotificationSettings({
    this.generalNotification = true,
    this.sound = false,
    this.vibrate = false,
    this.appUpdate = true,
    this.newServiceAvailable = false,
    this.newTipsAvailable = true,
  });

  NotificationSettings copyWith({
    bool? generalNotification,
    bool? sound,
    bool? vibrate,
    bool? appUpdate,
    bool? newServiceAvailable,
    bool? newTipsAvailable,
  }) {
    return NotificationSettings(
      generalNotification: generalNotification ?? this.generalNotification,
      sound: sound ?? this.sound,
      vibrate: vibrate ?? this.vibrate,
      appUpdate: appUpdate ?? this.appUpdate,
      newServiceAvailable: newServiceAvailable ?? this.newServiceAvailable,
      newTipsAvailable: newTipsAvailable ?? this.newTipsAvailable,
    );
  }
}

// Provider
final notificationSettingsProvider = StateNotifierProvider<NotificationSettingsNotifier, NotificationSettings>((ref) {
  return NotificationSettingsNotifier();
});

class NotificationSettingsNotifier extends StateNotifier<NotificationSettings> {
  NotificationSettingsNotifier() : super(NotificationSettings()) {
    _loadSettings();
  }

  Future<void> _loadSettings() async {
    final prefs = await SharedPreferences.getInstance();
    state = NotificationSettings(
      generalNotification: prefs.getBool('notif_general') ?? true,
      sound: prefs.getBool('notif_sound') ?? false,
      vibrate: prefs.getBool('notif_vibrate') ?? false,
      appUpdate: prefs.getBool('notif_app_update') ?? true,
      newServiceAvailable: prefs.getBool('notif_new_service') ?? false,
      newTipsAvailable: prefs.getBool('notif_new_tips') ?? true,
    );
  }

  Future<void> _saveSettings() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setBool('notif_general', state.generalNotification);
    await prefs.setBool('notif_sound', state.sound);
    await prefs.setBool('notif_vibrate', state.vibrate);
    await prefs.setBool('notif_app_update', state.appUpdate);
    await prefs.setBool('notif_new_service', state.newServiceAvailable);
    await prefs.setBool('notif_new_tips', state.newTipsAvailable);
  }

  void setGeneralNotification(bool value) {
    state = state.copyWith(generalNotification: value);
    _saveSettings();
  }

  void setSound(bool value) {
    state = state.copyWith(sound: value);
    _saveSettings();
  }

  void setVibrate(bool value) {
    state = state.copyWith(vibrate: value);
    _saveSettings();
  }

  void setAppUpdate(bool value) {
    state = state.copyWith(appUpdate: value);
    _saveSettings();
  }

  void setNewServiceAvailable(bool value) {
    state = state.copyWith(newServiceAvailable: value);
    _saveSettings();
  }

  void setNewTipsAvailable(bool value) {
    state = state.copyWith(newTipsAvailable: value);
    _saveSettings();
  }
}

class NotificationScreen extends ConsumerWidget {
  const NotificationScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final settings = ref.watch(notificationSettingsProvider);
    final notifier = ref.read(notificationSettingsProvider.notifier);

    return Scaffold(
      appBar: AppBar(
        leading: IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: () => context.pop(),
        ),
        title: const Text('Notification'),
      ),
      body: ListView(
        padding: const EdgeInsets.all(20),
        children: [
          _buildSwitchTile(
            title: 'General Notification',
            value: settings.generalNotification,
            onChanged: (v) => notifier.setGeneralNotification(v),
          ),
          
          const Divider(),
          
          _buildSwitchTile(
            title: 'Sound',
            value: settings.sound,
            onChanged: (v) => notifier.setSound(v),
          ),
          
          const Divider(),
          
          _buildSwitchTile(
            title: 'Vibrate',
            value: settings.vibrate,
            onChanged: (v) => notifier.setVibrate(v),
          ),
          
          const Divider(),
          
          _buildSwitchTile(
            title: 'App Update',
            value: settings.appUpdate,
            onChanged: (v) => notifier.setAppUpdate(v),
          ),
          
          const Divider(),
          
          _buildSwitchTile(
            title: 'New Service Available',
            value: settings.newServiceAvailable,
            onChanged: (v) => notifier.setNewServiceAvailable(v),
          ),
          
          const Divider(),
          
          _buildSwitchTile(
            title: 'New tips available',
            value: settings.newTipsAvailable,
            onChanged: (v) => notifier.setNewTipsAvailable(v),
          ),
        ],
      ),
    );
  }

  Widget _buildSwitchTile({
    required String title,
    required bool value,
    required ValueChanged<bool> onChanged,
  }) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(
            title,
            style: const TextStyle(
              fontSize: 16,
              fontWeight: FontWeight.w500,
            ),
          ),
          Switch(
            value: value,
            onChanged: onChanged,
            activeColor: Colors.white,
            activeTrackColor: Colors.green,
          ),
        ],
      ),
    );
  }
}
